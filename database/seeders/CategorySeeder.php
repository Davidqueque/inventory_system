<?php
// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and accessories',
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and fashion items',
            ],
            [
                'name' => 'Food & Beverages',
                'description' => 'Food items and drinks',
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and garden supplies',
            ],
            [
                'name' => 'Office Supplies',
                'description' => 'Stationery and office equipment',
            ],
            [
                'name' => 'Health & Beauty',
                'description' => 'Healthcare and beauty products',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
