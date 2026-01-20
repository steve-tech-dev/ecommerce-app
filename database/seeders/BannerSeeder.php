<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'image_url' => 'https://via.placeholder.com/800x300/FF6B6B/FFFFFF?text=Summer+Sale',
            'title' => 'Summer Sale',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::create([
            'image_url' => 'https://via.placeholder.com/800x300/4ECDC4/FFFFFF?text=New+Arrivals',
            'title' => 'New Arrivals',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Banner::create([
            'image_url' => 'https://via.placeholder.com/800x300/95E1D3/FFFFFF?text=Special+Offer',
            'title' => 'Special Offer',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
