<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Asus ROG',
            'price' => 15000000,
            'description' => 'Laptop gaming dengan spesifikasi tinggi',
            'image' => 'https://via.placeholder.com/300x200?text=Laptop'
        ]);

        Product::create([
            'name' => 'Smartphone Samsung S24',
            'price' => 12000000,
            'description' => 'Smartphone flagship terbaru',
            'image' => 'https://via.placeholder.com/300x200?text=Smartphone'
        ]);

        Product::create([
            'name' => 'Headphone Sony WH-1000XM5',
            'price' => 4500000,
            'description' => 'Headphone noise cancelling terbaik',
            'image' => 'https://via.placeholder.com/300x200?text=Headphone'
        ]);

        Product::create([
            'name' => 'Mouse Logitech MX Master 3',
            'price' => 2000000,
            'description' => 'Mouse wireless premium untuk produktivitas',
            'image' => 'https://via.placeholder.com/300x200?text=Mouse'
        ]);

        Product::create([
            'name' => 'Keyboard Mechanical Keychron K2',
            'price' => 1500000,
            'description' => 'Keyboard mechanical wireless dengan switch brown',
            'image' => 'https://via.placeholder.com/300x200?text=Keyboard'
        ]);
    }
}