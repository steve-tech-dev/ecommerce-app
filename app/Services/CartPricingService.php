<?php

namespace App\Services;

use App\Models\Cart;

class CartPricingService
{
    /**
     * Build the cart response payload (items + price summary).
     *
     * @return array{items:\Illuminate\Support\Collection,price_summary:array{items_total:float,delivery_charge:float,payable:float}}
     */
    public function build(Cart $cart): array
    {
        $cart->loadMissing('items.product');

        $items = $cart->items->map(function ($item) {
            $sellingPrice = (float) $item->product->selling_price;
            $lineTotal = (float) ($item->quantity * $sellingPrice);

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $item->product->name,
                'image_url' => $item->product->image_url,
                'mrp_price' => (float) $item->product->mrp_price,
                'selling_price' => $sellingPrice,
                'quantity' => $item->quantity,
                'line_total' => $lineTotal,
            ];
        });

        $itemsTotal = (float) $items->sum('line_total');
        $deliveryCharge = $itemsTotal > 0 ? (float) config('cart.delivery_charge', 20.00) : 0.00;
        $payable = $itemsTotal + $deliveryCharge;

        return [
            'items' => $items->values()->toArray(),
            'price_summary' => [
                'items_total' => round($itemsTotal, 2),
                'delivery_charge' => round($deliveryCharge, 2),
                'payable' => round($payable, 2),
            ],
        ];
    }
}

