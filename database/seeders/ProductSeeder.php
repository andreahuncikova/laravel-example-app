<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Smartphone',
                'detail' => 'A sleek smartphone with a powerful camera.',
            ],
            [
                'name' => 'Headphones',
                'detail' => 'Noise-cancelling headphones for immersive sound.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}