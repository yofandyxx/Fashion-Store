<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_pages_can_be_rendered(): void
    {
        $category = Category::create([
            'name' => 'Shoes',
            'slug' => 'shoes',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Running Shoes',
            'slug' => 'running-shoes',
            'description' => 'Comfortable shoes.',
            'price' => 50,
            'stock' => 5,
            'sku' => 'RUN-001',
            'is_active' => true,
        ]);

        $this->get('/products')->assertOk()->assertSee('Running Shoes');
        $this->get("/products/{$product->slug}")->assertOk()->assertSee('Comfortable shoes.');
    }

    public function test_authenticated_user_can_add_product_to_cart_with_normal_form_post(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Accessories', 'slug' => 'accessories']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Leather Belt',
            'slug' => 'leather-belt',
            'description' => 'A sturdy belt.',
            'price' => 20,
            'stock' => 2,
            'sku' => 'BELT-001',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_cart_cannot_exceed_available_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Bags', 'slug' => 'bags']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Canvas Bag',
            'slug' => 'canvas-bag',
            'description' => 'A useful bag.',
            'price' => 30,
            'stock' => 1,
            'sku' => 'BAG-001',
            'is_active' => true,
        ]);

        $this->actingAs($user)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }
}
