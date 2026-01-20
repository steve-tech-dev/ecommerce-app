<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Milk 1L',
                'description' => 'Fresh whole milk',
                'image_url' => 'https://via.placeholder.com/300x300/FFE66D/000000?text=Milk+1L',
                'variant_text' => '1 Liter',
                'mrp_price' => 30.00,
                'selling_price' => 25.00,
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Bread White',
                'description' => 'Fresh white bread',
                'image_url' => 'https://via.placeholder.com/300x300/FF6B6B/FFFFFF?text=Bread',
                'variant_text' => '400g',
                'mrp_price' => 35.00,
                'selling_price' => 30.00,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Eggs',
                'description' => 'Farm fresh eggs',
                'image_url' => 'https://via.placeholder.com/300x300/4ECDC4/FFFFFF?text=Eggs',
                'variant_text' => 'Dozen',
                'mrp_price' => 80.00,
                'selling_price' => 70.00,
                'stock' => 75,
                'is_active' => true,
            ],
            [
                'name' => 'Rice Basmati',
                'description' => 'Premium basmati rice',
                'image_url' => 'https://via.placeholder.com/300x300/95E1D3/000000?text=Rice',
                'variant_text' => '1kg',
                'mrp_price' => 120.00,
                'selling_price' => 100.00,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Tomatoes',
                'description' => 'Fresh red tomatoes',
                'image_url' => 'https://via.placeholder.com/300x300/FF6B6B/FFFFFF?text=Tomatoes',
                'variant_text' => '1kg',
                'mrp_price' => 50.00,
                'selling_price' => 40.00,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Onions',
                'description' => 'Fresh onions',
                'image_url' => 'https://via.placeholder.com/300x300/FFE66D/000000?text=Onions',
                'variant_text' => '1kg',
                'mrp_price' => 40.00,
                'selling_price' => 35.00,
                'stock' => 80,
                'is_active' => true,
            ],
            [
                'name' => 'Potatoes',
                'description' => 'Fresh potatoes',
                'image_url' => 'https://via.placeholder.com/300x300/95E1D3/000000?text=Potatoes',
                'variant_text' => '1kg',
                'mrp_price' => 30.00,
                'selling_price' => 25.00,
                'stock' => 90,
                'is_active' => true,
            ],
            [
                'name' => 'Bananas',
                'description' => 'Fresh bananas',
                'image_url' => 'https://via.placeholder.com/300x300/FFE66D/000000?text=Bananas',
                'variant_text' => '1 Dozen',
                'mrp_price' => 60.00,
                'selling_price' => 50.00,
                'stock' => 55,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
