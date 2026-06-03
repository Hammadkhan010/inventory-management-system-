<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Electronics',
            'Grocery',
            'Home Appliances',
            'Pharmacy',
            'Cosmetics',
            'Beverages'
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
