<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created_with_decimal_price()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/products', [
            'name' => 'iPhone',
            'description' => 'Phone',
            'price' => 19.99,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'iPhone',
            'price' => 19.99,
            'user_id' => $user->id,
        ]);
    }
}
