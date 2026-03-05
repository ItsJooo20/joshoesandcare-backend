<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $cleaning = Category::create([
            'name' => 'Cleaning Services',
            'slug' => 'cleaning-services',
            'description' => 'Professional shoe cleaning services',
            'icon' => 'cleaning',
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Basic Cleaning',
            'slug' => 'basic-cleaning',
            'description' => 'Surface cleaning for everyday shoes',
            'parent_id' => $cleaning->id,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Deep Cleaning',
            'slug' => 'deep-cleaning',
            'description' => 'Thorough cleaning including insoles and inner parts',
            'parent_id' => $cleaning->id,
            'is_active' => true,
        ]);

        $repair = Category::create([
            'name' => 'Repair & Restoration',
            'slug' => 'repair-restoration',
            'description' => 'Shoe repair and restoration services',
            'icon' => 'repair',
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Repainting',
            'slug' => 'repainting',
            'description' => 'Color restoration and repainting',
            'parent_id' => $repair->id,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Sole Repair',
            'slug' => 'sole-repair',
            'description' => 'Sole repair and replacement',
            'parent_id' => $repair->id,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Physical Products',
            'slug' => 'physical-products',
            'description' => 'Shoe care products for purchase',
            'icon' => 'product',
            'is_active' => true,
        ]);
    }
}
