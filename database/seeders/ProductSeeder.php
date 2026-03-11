<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop ASUS ROG', 'price' => 15000000],
            ['name' => 'Mouse Logitech', 'price' => 250000],
            ['name' => 'Keyboard Mechanical', 'price' => 750000],
            ['name' => 'Monitor Samsung 24"', 'price' => 2000000],
            ['name' => 'Headset Gaming', 'price' => 500000],
            ['name' => 'SSD NVMe 512GB', 'price' => 850000],
            ['name' => 'RAM DDR4 16GB', 'price' => 950000],
            ['name' => 'Webcam Full HD', 'price' => 450000],
            ['name' => 'Speaker Bluetooth', 'price' => 350000],
            ['name' => 'USB Hub 4 Port', 'price' => 150000],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
