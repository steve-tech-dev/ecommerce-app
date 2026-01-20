<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\ProductUnavailableException;
use App\Http\Requests\StoreCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartPricingService $pricing,
    ) {
    }

    /**
     * Get or create user cart with items
     */
    private function getUserCart(User $user): Cart
    {
        return Cart::with('items.product')
            ->firstOrCreate(['user_id' => $user->id]);
    }

    /**
     * Get current user cart with price summary
     */
    public function show(Request $request): JsonResponse
    {
        $cart = $this->getUserCart($request->user());
        $cartData = $this->pricing->build($cart);

        return (new \App\Http\Resources\CartResource($cartData))->response();
    }

    /**
     * Add or update cart item
     */
    public function store(StoreCartItemRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();
        $cart = $this->getUserCart($user);
        $product = Product::findOrFail($data['product_id']);

        if (!$product->is_active) {
            throw new ProductUnavailableException($product->name);
        }

        if ($data['quantity'] > 0 && $product->stock < $data['quantity']) {
            throw new InsufficientStockException($product->name, $data['quantity'], $product->stock);
        }

        $item = CartItem::updateOrCreate(
            ['cart_id' => $cart->id, 'product_id' => $product->id],
            $data['quantity'] > 0 
                ? [
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $data['quantity'], 
                    'price_at_time' => $product->selling_price
                ]
                : []
        );

        if ($data['quantity'] === 0 && $item->exists) {
            $item->delete();
        }

        // Get a fresh cart instance from database with updated items
        $cart->refresh();
        $cart->load('items.product');
        $cartData = $this->pricing->build($cart);

        return (new \App\Http\Resources\CartResource($cartData))->response();
    }

    /**
     * Remove cart item
     */
    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        $this->authorize('delete', $cartItem);
        $cartItem->delete();

        return $this->show($request);
    }
}
