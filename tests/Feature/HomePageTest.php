<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function home_page_displays_products()
    {
        Product::create([
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => 99.99,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Test Product');
    }
}
