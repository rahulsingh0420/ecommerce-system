<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run() :void
    {
        Product::create([
            'name' => 'Laptop',
            'description' => 'High-performance laptop',
            'price' => 999.99,
            'stock' => 10,
            'image' => 'laptop.jpg'
        ]);

        Product::create([
            'name' => 'Smartphone',
            'description' => 'Latest smartphone',
            'price' => 699.99,
            'stock' => 15,
            'image' => 'smartphone.jpg'
        ]);

        Product::create([
            'name' => 'Headphones',
            'description' => 'Wireless headphones',
            'price' => 199.99,
            'stock' => 25,
            'image' => 'headphones.jpg'
        ]);

        Product::create([
            'name' => 'Keyboard',
            'description' => 'Mechanical keyboard',
            'price' => 149.99,
            'stock' => 30,
            'image' => 'keyboard.jpg'
        ]);
    }
}
