<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'address_line1' => fake()->streetAddress(),
            'address_line2' => fake()->secondaryAddress(),
            'address_line3' => fake()->city(),
            'items_total' => fake()->randomFloat(2, 10, 1000),
            'delivery_charge' => 20.00,
            'total_price' => fn(array $attributes) => $attributes['items_total'] + $attributes['delivery_charge'],
            'status' => OrderStatus::PENDING,
        ];
    }
}
