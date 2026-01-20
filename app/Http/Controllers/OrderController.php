<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\NegativeStockException;
use App\Exceptions\ProductUnavailableException;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(
        protected CartPricingService $pricing,
    ) {
    }

    /**
     * Place order from cart
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        return DB::transaction(function () use ($user, $data) {
            $cart = Cart::with(['items.product'])->where('user_id', $user->id)->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw new EmptyCartException();
            }

            $pricing = $this->pricing->build($cart);
            
            // Lock products once for both validation and order creation
            $productIds = $cart->items->pluck('product_id')->unique()->values();
            $lockedProducts = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = $this->validateCartItems($cart, $lockedProducts);
            if (!empty($errors)) {
                return response()->json([
                    'message' => 'Order cannot be placed',
                    'errors' => $errors
                ], 400);
            }

            $order = $this->createOrderWithItems($user, $data, $cart, $pricing, $lockedProducts);
            $order->load('items.product');

            return response()->json([
                'order_id' => $order->id,
                'status' => $order->status->value,
                'price_summary' => [
                    'items_total' => (float) $order->items_total,
                    'delivery_charge' => (float) $order->delivery_charge,
                    'payable' => (float) $order->total_price,
                ],
            ], 201);
        });
    }

    /**
     * Validate cart items availability and stock
     */
    private function validateCartItems(Cart $cart, Collection $lockedProducts): array
    {
        $errors = [];

        foreach ($cart->items as $item) {
            $product = $lockedProducts->get($item->product_id);

            if (!$product || !$product->is_active) {
                $errors[] = (new ProductUnavailableException($item->product?->name ?? 'Unknown'))->getMessage();
            } elseif ($product->stock < $item->quantity) {
                $errors[] = (new InsufficientStockException($product->name, $item->quantity, $product->stock))->getMessage();
            }
        }

        return $errors;
    }

    /**
     * Create order with items and reduce product stock
     */
    private function createOrderWithItems(
        User $user,
        array $data,
        Cart $cart,
        array $pricing,
        Collection $lockedProducts
    ): Order {
        $itemsTotal = (float) $pricing['price_summary']['items_total'];
        $deliveryCharge = (float) $pricing['price_summary']['delivery_charge'];
        $payable = (float) $pricing['price_summary']['payable'];

        $order = Order::create([
            'user_id' => $user->id,
            'address_line1' => $data['address_line1'],
            'address_line2' => $data['address_line2'] ?? null,
            'address_line3' => $data['address_line3'] ?? null,
            'items_total' => $itemsTotal,
            'delivery_charge' => $deliveryCharge,
            'total_price' => $payable,
            'status' => OrderStatus::PENDING,
        ]);

        foreach ($cart->items as $item) {
            $product = $lockedProducts->get($item->product_id);
            
            // Calculate stock after decrement without querying database
            $newStock = $product->stock - $item->quantity;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $product->selling_price,
            ]);

            // Ensure stock doesn't go negative before decrementing
            if ($newStock < 0) {
                throw new NegativeStockException($product->name);
            }

            $product->decrement('stock', $item->quantity);
        }

        $cart->items()->delete();

        return $order;
    }

    /**
     * Get order details
     */
    public function show(Order $order): JsonResponse
    {
        $this->authorize('view', $order);
        $order->load('items.product');

        return (new OrderResource($order))->response();
    }
}
