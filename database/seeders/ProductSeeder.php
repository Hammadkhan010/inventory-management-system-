<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $electronics = Category::where('name', 'Electronics')->first()->id;
        $grocery = Category::where('name', 'Grocery')->first()->id;
        $beverages = Category::where('name', 'Beverages')->first()->id;

        $samsung = Supplier::where('name', 'Samsung Global')->first()->id;
        $nestle = Supplier::where('name', 'Nestle Food Group')->first()->id;

        $products = [
            [
                'name' => 'Samsung Galaxy S23',
                'category_id' => $electronics,
                'supplier_id' => $samsung,
                'sku' => 'SAM-GS23-001',
                'price' => 899.99,
                'quantity' => 15
            ],
            [
                'name' => 'Nestle Milo 400g',
                'category_id' => $grocery,
                'supplier_id' => $nestle,
                'sku' => 'NES-MILO-400',
                'price' => 5.50,
                'quantity' => 50
            ],
            [
                'name' => 'Coca Cola 1.5L',
                'category_id' => $beverages,
                'supplier_id' => $nestle,
                'sku' => 'COKE-15L-001',
                'price' => 1.75,
                'quantity' => 120
            ],
            [
                'name' => 'Samsung 4K Smart TV',
                'category_id' => $electronics,
                'supplier_id' => $samsung,
                'sku' => 'SAM-TV-4K55',
                'price' => 1200.00,
                'quantity' => 8
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
