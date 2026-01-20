<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'variant_text' => $this->variant_text,
            'image_url' => $this->image_url,
            'mrp_price' => (float) $this->mrp_price,
            'selling_price' => (float) $this->selling_price,
            'stock' => $this->stock,
            'is_active' => $this->is_active,
        ];
    }
}
