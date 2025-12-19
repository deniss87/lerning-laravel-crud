<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductCreateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function product_can_be_created_with_decimal_price()
    {
        $response = $this->post('/products', [
            'name' => 'iPhone',
            'description' => 'Phone',
            'price' => 19.99,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'name' => 'iPhone',
            'price' => 19.99,
        ]);
    }
}
