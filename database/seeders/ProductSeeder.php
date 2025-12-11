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
    public function run(): void
    {
        $products = [
            [
                'name' => 'Smartphone',
                'description' => 'latest Smartphone model',
                'price' => 699.99,
                'quantity' => 25

            ],
            [
                'name' => 'Keyboard',
                'description' => 'Mechanical gaming keyboard',
                'price' => 129.99,
                'quantity' => 15

            ],
            [
                'name' => 'Wireless Headphones',
                'description' => 'Noise-cancelling over-ear headphones',
                'price' => 199.99,
                'quantity' => 40

            ],
            [
                'name' => 'Smartwatch',
                'description' => 'Feature-rich smartwatch with fitness tracking',
                'price' => 249.99,
                'quantity' => 30

            ],
        ];
        foreach($products as $product){
            Product::create($product);
        }
    }
}
