<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        // This resource is used for CartPricingService output
        // which is already an array with items and price_summary
        if (is_array($this->resource)) {
            return [
                'items' => $this->resource['items'] ?? [],
                'price_summary' => $this->resource['price_summary'] ?? [],
            ];
        }

        // Fallback for Cart model
        return [
            'items' => CartItemResource::collection($this->whenLoaded('items')),
            'price_summary' => [
                'items_total' => (float) ($this->items_total ?? 0),
                'delivery_charge' => (float) ($this->delivery_charge ?? 0),
                'payable' => (float) ($this->payable ?? 0),
            ],
        ];
    }
}
