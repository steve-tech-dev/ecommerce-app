<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_endpoints_work_without_auth(): void
    {
        $this->seed();

        $this->getJson('/api/banners')->assertOk();
        $this->getJson('/api/products')->assertOk();
    }

    public function test_cart_add_update_remove_flow(): void
    {
        $this->seed();

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $product = Product::active()->firstOrFail();

        // Add
        $this->actingAs($user)
            ->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])
            ->assertOk()
            ->assertJsonPath('items.0.product_id', $product->id)
            ->assertJsonPath('items.0.quantity', 2);

        // Update
        $this->actingAs($user)
            ->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 3])
            ->assertOk()
            ->assertJsonPath('items.0.quantity', 3);

        // Remove (quantity 0)
        $this->actingAs($user)
            ->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 0])
            ->assertOk()
            ->assertJsonCount(0, 'items');
    }

    public function test_cannot_place_order_with_empty_cart(): void
    {
        $this->seed();

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->actingAs($user)
            ->postJson('/api/orders', [
                'address_line1' => 'Line 1',
                'address_line2' => 'Line 2',
                'address_line3' => 'Line 3',
            ])
            ->assertStatus(400)
            ->assertJsonPath('message', 'Cart is empty');
    }

    public function test_cannot_place_order_when_insufficient_stock(): void
    {
        $this->seed();

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $product->update(['stock' => 1]);

        // First add a valid quantity to create the cart item
        $this->actingAs($user)->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertOk();

        // Force cart to have a quantity above stock (simulates stale cart)
        $cartItem = $user->cart()->firstOrFail()->items()->where('product_id', $product->id)->firstOrFail();
        $cartItem->update(['quantity' => 2]);

        $this->actingAs($user)
            ->postJson('/api/orders', [
                'address_line1' => 'Line 1',
                'address_line2' => 'Line 2',
                'address_line3' => 'Line 3',
            ])
            ->assertStatus(400)
            ->assertJsonPath('message', 'Order cannot be placed');
    }

    public function test_successful_order_reduces_stock_and_clears_cart(): void
    {
        $this->seed();

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $product->update(['stock' => 10]);

        $this->actingAs($user)->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertOk();

        $resp = $this->actingAs($user)
            ->postJson('/api/orders', [
                'address_line1' => 'Line 1',
                'address_line2' => 'Line 2',
                'address_line3' => 'Line 3',
            ])
            ->assertCreated()
            ->assertJsonStructure(['order_id', 'status', 'price_summary']);

        $orderId = $resp->json('order_id');
        $this->actingAs($user)->getJson("/api/orders/{$orderId}")->assertOk();

        $this->assertDatabaseHas('orders', ['id' => $orderId, 'user_id' => $user->id]);
        $this->assertDatabaseHas('order_items', ['order_id' => $orderId, 'product_id' => $product->id, 'quantity' => 2]);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 8]);
        $this->assertDatabaseCount('cart_items', 0);
    }
}

