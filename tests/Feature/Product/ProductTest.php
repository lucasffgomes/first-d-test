<?php

namespace Tests\Feature\Product;

use App\Domain\Product\Models\Product;
use App\Domain\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);
        return $token;
    }

    public function test_can_list_products()
    {
        Product::factory()->count(5)->create();
        $token = $this->authenticate();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'current_page',
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'price',
                            'stock'
                        ]
                    ]
                ]
            ]);
    }

    public function test_can_create_product()
    {
        $token = $this->authenticate();
        $productData = [
            'name' => 'New Product',
            'description' => 'Description',
            'price' => 50.00,
            'stock' => 10,
        ];

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/products', $productData);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'New Product']);

        $this->assertDatabaseHas('products', ['name' => 'New Product']);
    }

    public function test_can_update_product()
    {
        $product = Product::factory()->create();
        $token = $this->authenticate();

        $updateData = ['name' => 'Updated Name'];

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->patchJson("/api/products/{$product->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Name']);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Name']);
    }

    public function test_can_delete_product()
    {
        $product = Product::factory()->create();
        $token = $this->authenticate();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
