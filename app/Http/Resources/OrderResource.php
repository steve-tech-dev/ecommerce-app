<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'address' => [
                'line1' => $this->address_line1,
                'line2' => $this->address_line2,
                'line3' => $this->address_line3,
            ],
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'price_summary' => [
                'items_total' => (float) $this->items_total,
                'delivery_charge' => (float) $this->delivery_charge,
                'payable' => (float) $this->total_price,
            ],
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
