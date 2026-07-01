<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use DatabaseTransactions;

    private $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->category = \App\Models\Category::create([
            'name' => 'Test Category',
            'image' => 'https://example.com/category.jpg'
        ]);
    }

    public function test_can_list_products(): void
    {
        \App\Models\Product::create([
            'title' => 'Product 1',
            'price' => 19.99,
            'description' => 'Description 1',
            'category_id' => $this->category->id,
            'images' => ['https://example.com/p1.jpg']
        ]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
                 ->assertJsonCount(\App\Models\Product::count())
                 ->assertJsonFragment([
                     'title' => 'Product 1',
                     'price' => 19.99,
                 ]);
    }

    public function test_can_get_product_detail(): void
    {
        $product = \App\Models\Product::create([
            'title' => 'Product 1',
            'price' => 19.99,
            'description' => 'Description 1',
            'category_id' => $this->category->id,
            'images' => ['https://example.com/p1.jpg']
        ]);

        $response = $this->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('title', 'Product 1')
                 ->assertJsonPath('category.name', 'Test Category');
    }

    public function test_can_create_product(): void
    {
        $payload = [
            'title' => 'New Product',
            'price' => 29.99,
            'description' => 'A nice product description',
            'categoryId' => $this->category->id,
            'images' => ['https://example.com/new.jpg']
        ];

        $response = $this->postJson('/api/v1/products', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('title', 'New Product')
                 ->assertJsonPath('price', 29.99)
                 ->assertJsonPath('category.id', $this->category->id);

        $this->assertDatabaseHas('products', [
            'title' => 'New Product',
            'price' => 29.99,
            'category_id' => $this->category->id
        ]);
    }

    public function test_create_product_validation(): void
    {
        $payload = [
            'title' => '',
            'price' => 'invalid-price',
            'categoryId' => 9999, // Non-existent
        ];

        $response = $this->postJson('/api/v1/products', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title', 'price', 'description', 'categoryId', 'images']);
    }

    public function test_can_update_product(): void
    {
        $product = \App\Models\Product::create([
            'title' => 'Old Product',
            'price' => 15.00,
            'description' => 'Old Description',
            'category_id' => $this->category->id,
            'images' => ['https://example.com/old.jpg']
        ]);

        $payload = [
            'title' => 'Updated Product',
            'price' => 25.50
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('title', 'Updated Product')
                 ->assertJsonPath('price', 25.50);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'title' => 'Updated Product',
            'price' => 25.50
        ]);
    }

    public function test_can_delete_product(): void
    {
        $product = \App\Models\Product::create([
            'title' => 'Product to Delete',
            'price' => 10.00,
            'description' => 'Description',
            'category_id' => $this->category->id,
            'images' => ['https://example.com/del.jpg']
        ]);

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertTrue($response->json());

        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);
    }
}
