<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'name' => $this->product->name,
            'image_url' => $this->product->image_url,
            'quantity' => $this->quantity,
            'price' => (float) $this->price,
            'line_total' => (float) ($this->quantity * $this->price),
        ];
    }
}
