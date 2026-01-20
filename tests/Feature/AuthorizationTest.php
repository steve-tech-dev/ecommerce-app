<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_product_admin_endpoints(): void
    {
        $this->seed();
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $user->update(['is_admin' => false]);

        $product = Product::firstOrFail();

        // List products
        $this->actingAs($user)
            ->getJson('/api/admin/products')
            ->assertForbidden();

        // Create product
        $this->actingAs($user)
            ->postJson('/api/admin/products', [
                'name' => 'Test Product',
                'mrp_price' => 100,
                'selling_price' => 80,
                'stock' => 10,
            ])
            ->assertForbidden();

        // Update product
        $this->actingAs($user)
            ->putJson("/api/admin/products/{$product->id}", [
                'name' => 'Updated Product',
            ])
            ->assertForbidden();

        // Delete product
        $this->actingAs($user)
            ->deleteJson("/api/admin/products/{$product->id}")
            ->assertForbidden();
    }

    public function test_admin_can_access_product_admin_endpoints(): void
    {
        $this->seed();
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $user->update(['is_admin' => true]);

        $product = Product::firstOrFail();

        // List products
        $this->actingAs($user)
            ->getJson('/api/admin/products')
            ->assertOk();

        // Create product
        $this->actingAs($user)
            ->postJson('/api/admin/products', [
                'name' => 'Test Product',
                'image_url' => 'https://via.placeholder.com/300x300',
                'mrp_price' => 100,
                'selling_price' => 80,
                'stock' => 10,
            ])
            ->assertCreated();

        // Update product
        $this->actingAs($user)
            ->putJson("/api/admin/products/{$product->id}", [
                'name' => 'Updated Product',
            ])
            ->assertOk();

        // Delete product
        $this->actingAs($user)
            ->deleteJson("/api/admin/products/{$product->id}")
            ->assertOk();
    }

    public function test_non_admin_cannot_access_banner_admin_endpoints(): void
    {
        $this->seed();
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $user->update(['is_admin' => false]);

        $banner = Banner::firstOrFail();

        // List banners
        $this->actingAs($user)
            ->getJson('/api/admin/banners')
            ->assertForbidden();

        // Get single banner
        $this->actingAs($user)
            ->getJson("/api/admin/banners/{$banner->id}")
            ->assertForbidden();

        // Create banner (would need file upload, but testing authorization)
        $this->actingAs($user)
            ->postJson('/api/admin/banners', [
                'title' => 'Test Banner',
            ])
            ->assertForbidden();

        // Update banner
        $this->actingAs($user)
            ->putJson("/api/admin/banners/{$banner->id}", [
                'title' => 'Updated Banner',
            ])
            ->assertForbidden();

        // Delete banner
        $this->actingAs($user)
            ->deleteJson("/api/admin/banners/{$banner->id}")
            ->assertForbidden();
    }

    public function test_admin_can_access_banner_admin_endpoints(): void
    {
        $this->seed();
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $user->update(['is_admin' => true]);

        $banner = Banner::firstOrFail();

        // List banners
        $this->actingAs($user)
            ->getJson('/api/admin/banners')
            ->assertOk();

        // Get single banner
        $this->actingAs($user)
            ->getJson("/api/admin/banners/{$banner->id}")
            ->assertOk();
    }

    public function test_user_can_only_view_own_orders(): void
    {
        $this->seed();
        $user1 = User::where('email', 'test@example.com')->firstOrFail();
        $user2 = User::factory()->create();

        // Create order for user1
        $order = Order::factory()->create(['user_id' => $user1->id]);

        // User1 can view their own order
        $this->actingAs($user1)
            ->getJson("/api/orders/{$order->id}")
            ->assertOk();

        // User2 cannot view user1's order
        $this->actingAs($user2)
            ->getJson("/api/orders/{$order->id}")
            ->assertForbidden();
    }

    public function test_user_can_only_delete_own_cart_items(): void
    {
        $this->seed();
        $user1 = User::where('email', 'test@example.com')->firstOrFail();
        $user2 = User::factory()->create();

        // Create cart and item for user1
        $cart1 = $user1->cart()->firstOrCreate(['user_id' => $user1->id]);
        $product = Product::firstOrFail();
        $cartItem = $cart1->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'price_at_time' => $product->selling_price,
        ]);

        // User1 can delete their own cart item
        $this->actingAs($user1)
            ->deleteJson("/api/cart/items/{$cartItem->id}")
            ->assertOk();

        // Recreate for user2 test
        $cartItem = $cart1->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'price_at_time' => $product->selling_price,
        ]);

        // User2 cannot delete user1's cart item
        $this->actingAs($user2)
            ->deleteJson("/api/cart/items/{$cartItem->id}")
            ->assertForbidden();
    }

    public function test_public_endpoints_are_accessible_without_auth(): void
    {
        $this->seed();

        // Banners
        $this->getJson('/api/banners')->assertOk();

        // Products
        $this->getJson('/api/products')->assertOk();

        $product = Product::active()->firstOrFail();
        $this->getJson("/api/products/{$product->id}")->assertOk();
    }
}
