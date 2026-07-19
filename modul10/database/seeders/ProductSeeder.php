<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'product_code' => 'PRD-001',
                'name' => 'Laptop ASUS ROG',
                'description' => 'Laptop gaming dengan prosesor Intel i7, RAM 16GB, SSD 512GB',
                'price' => 15000000,
                'stock' => 10,
                'category' => 'Electronics',
                'status' => 'active'
            ],
            [
                'product_code' => 'PRD-002',
                'name' => 'Smartphone Samsung Galaxy',
                'description' => 'Smartphone dengan layar AMOLED 6.7 inch, kamera 108MP',
                'price' => 8000000,
                'stock' => 25,
                'category' => 'Electronics',
                'status' => 'active'
            ],
            [
                'product_code' => 'PRD-003',
                'name' => 'Meja Kayu Jati',
                'description' => 'Meja kayu jati solid dengan finishing natural',
                'price' => 2500000,
                'stock' => 5,
                'category' => 'Furniture',
                'status' => 'active'
            ],
            [
                'product_code' => 'PRD-004',
                'name' => 'Kursi Kantor Ergonomic',
                'description' => 'Kursi kantor dengan sandaran tinggi dan adjustable',
                'price' => 1800000,
                'stock' => 15,
                'category' => 'Furniture',
                'status' => 'inactive'
            ],
            [
                'product_code' => 'PRD-005',
                'name' => 'Headphone Sony WH-1000XM4',
                'description' => 'Headphone wireless dengan noise cancelling terbaik',
                'price' => 3500000,
                'stock' => 20,
                'category' => 'Audio',
                'status' => 'active'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}