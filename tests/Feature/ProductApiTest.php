<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;

use Laravel\Sanctum\Sanctum;

class ProductApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $supplier1 = Supplier::factory()->create();
        $supplier2 = Supplier::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'Laptop',
            'price' => 5000,
            'stock' => 20,

            'supplier_ids' => [
                $supplier1->id,
                $supplier2->id
            ]
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('products', [
            'name' => 'Laptop'
        ]);

        $this->assertDatabaseHas('product_supplier', [
            'supplier_id' => $supplier1->id
        ]);

        $this->assertDatabaseHas('product_supplier', [
            'supplier_id' => $supplier2->id
        ]);
    }

    public function test_user_can_filter_products(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'price' => 500
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/products?min_price=200");

        $response->assertOk();

        $response->assertJsonMissing([
            'price' => 100
        ]);
    }

    public function test_user_can_soft_delete_product(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertOk();

        $this->assertSoftDeleted('products', [
            'id' => $product->id
        ]);
    }

    public function test_products_pagination_works(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        Product::factory()->count(30)->create();

        $response = $this->getJson('/api/products?page=1');

        $response->assertOk();

        $response->assertJsonStructure([
            'data',
            'links',
            'meta'
        ]);

        $this->assertCount(10, $response->json('data')); // default paginate(10)
    }

    public function test_unauthorized_user_cannot_access_products(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertStatus(401);
    }
}
