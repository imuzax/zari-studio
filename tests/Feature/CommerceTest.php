<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_product_and_sitemap_are_public(): void
    {
        $category = Category::query()->create([
            'name' => 'Hampers',
            'slug' => 'hampers',
            'is_active' => true,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Saffron Hamper',
            'slug' => 'saffron-hamper',
            'price' => 1000,
            'stock' => 5,
            'is_active' => true,
            'meta_title' => 'Saffron Hamper',
        ]);

        $this->get(route('home'))->assertOk();
        $this->get(route('products.show', $product))->assertOk();
        $this->get(route('sitemap'))->assertOk()->assertHeader('content-type', 'application/xml; charset=UTF-8');
        $this->get(route('robots'))->assertOk();
    }

    public function test_guest_can_checkout_and_stock_drops(): void
    {
        $category = Category::query()->create([
            'name' => 'Hampers',
            'slug' => 'hampers',
            'is_active' => true,
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Saffron Hamper',
            'slug' => 'saffron-hamper',
            'price' => 1000,
            'stock' => 4,
            'is_active' => true,
            'track_stock' => true,
        ]);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Asha Mehta',
            'email' => 'asha@example.com',
            'phone' => '9811111111',
            'shipping_name' => 'Asha Mehta',
            'shipping_phone' => '9811111111',
            'shipping_line1' => '14 Pali Hill',
            'shipping_city' => 'Mumbai',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '400050',
            'payment_method' => 'upi',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'email' => 'asha@example.com',
            'status' => 'pending',
        ]);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_customers_cannot_open_admin_and_staff_can(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route('admin.settings.edit'))->assertOk();
    }
}
