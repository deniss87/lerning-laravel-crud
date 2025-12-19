<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'MacBook Pro 14"',
            'description' => 'Apple M3 Pro, 18GB RAM, 512GB SSD',
            'image' => 'https://picsum.photos/400/300?1',
            'price' => 1999.99,
        ]);

        Product::create([
            'name' => 'iPhone 15 Pro',
            'description' => 'Titanium body, 128GB storage',
            'image' => 'https://picsum.photos/400/300?1',
            'price' => 1199.00,
        ]);

        Product::create([
            'name' => 'Sony WH-1000XM5',
            'description' => 'Noise cancelling headphones',
            'image' => 'https://picsum.photos/400/300?1',
            'price' => 399.00,
        ]);
    }
    
}
