<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Ordinateur Portable HP', 'description' => 'HP Pavilion 15', 'price' => 450000, 'quantity' => 15, 'category' => 'Informatique'],
            ['name' => 'Souris Sans Fil', 'description' => 'Logitech M185', 'price' => 8500, 'quantity' => 50, 'category' => 'Accessoires'],
            ['name' => 'Clavier Mécanique', 'description' => 'Clavier RGB', 'price' => 25000, 'quantity' => 30, 'category' => 'Accessoires'],
            ['name' => 'Écran 24 pouces', 'description' => 'Samsung Full HD', 'price' => 85000, 'quantity' => 20, 'category' => 'Informatique'],
            ['name' => 'Imprimante Canon', 'description' => 'Canon Pixma', 'price' => 65000, 'quantity' => 12, 'category' => 'Bureautique'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
