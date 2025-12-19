<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductShowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function product_page_can_be_opened()
    {
        $product = Product::create([
            'name' => 'MacBook',
            'description' => 'Laptop',
            'price' => 1999,
        ]);

        $response = $this->get("/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertSee('MacBook');
    }
}
