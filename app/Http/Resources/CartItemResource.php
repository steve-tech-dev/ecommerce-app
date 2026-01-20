<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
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
            'mrp_price' => (float) $this->product->mrp_price,
            'selling_price' => (float) $this->product->selling_price,
            'quantity' => $this->quantity,
            'line_total' => (float) ($this->quantity * $this->product->selling_price),
        ];
    }
}
