<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $basicCleaning = Category::where('slug', 'basic-cleaning')->first();
        $deepCleaning = Category::where('slug', 'deep-cleaning')->first();
        $repainting = Category::where('slug', 'repainting')->first();
        $soleRepair = Category::where('slug', 'sole-repair')->first();
        $products = Category::where('slug', 'physical-products')->first();

        // Cleaning Services
        Product::create([
            'category_id' => $basicCleaning->id,
            'type' => 'service',
            'name' => 'Basic Cleaning - Sneakers',
            'slug' => 'basic-cleaning-sneakers',
            'description' => 'Surface cleaning for sneakers including upper, midsole, and outsole.',
            'base_price' => 50000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $basicCleaning->id,
            'type' => 'service',
            'name' => 'Basic Cleaning - Leather Shoes',
            'slug' => 'basic-cleaning-leather',
            'description' => 'Gentle surface cleaning for leather shoes.',
            'base_price' => 60000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $deepCleaning->id,
            'type' => 'service',
            'name' => 'Deep Cleaning - Sneakers',
            'slug' => 'deep-cleaning-sneakers',
            'description' => 'Full deep cleaning including insoles, inner lining, and deodorizing.',
            'base_price' => 85000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $deepCleaning->id,
            'type' => 'service',
            'name' => 'Deep Cleaning - Leather Shoes',
            'slug' => 'deep-cleaning-leather',
            'description' => 'Complete leather shoe deep cleaning with conditioning.',
            'base_price' => 100000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $deepCleaning->id,
            'type' => 'service',
            'name' => 'Deep Cleaning - Suede/Nubuck',
            'slug' => 'deep-cleaning-suede',
            'description' => 'Specialized deep cleaning for suede and nubuck materials.',
            'base_price' => 110000,
            'is_active' => true,
        ]);

        // Repair Services
        Product::create([
            'category_id' => $repainting->id,
            'type' => 'service',
            'name' => 'Repainting - Full Shoe',
            'slug' => 'repainting-full',
            'description' => 'Complete shoe repainting with color matching.',
            'base_price' => 200000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $repainting->id,
            'type' => 'service',
            'name' => 'Repainting - Partial/Touch Up',
            'slug' => 'repainting-partial',
            'description' => 'Partial repainting for scuffs and worn areas.',
            'base_price' => 120000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $soleRepair->id,
            'type' => 'service',
            'name' => 'Sole Reglue',
            'slug' => 'sole-reglue',
            'description' => 'Professional sole re-gluing service.',
            'base_price' => 75000,
            'is_active' => true,
        ]);

        // Physical Products
        Product::create([
            'category_id' => $products->id,
            'type' => 'product',
            'name' => 'Shoe Perfume - Fresh Scent',
            'slug' => 'shoe-perfume-fresh',
            'description' => 'Long-lasting shoe deodorizer with fresh scent.',
            'base_price' => 45000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $products->id,
            'type' => 'product',
            'name' => 'Shoe Cleaning Kit',
            'slug' => 'shoe-cleaning-kit',
            'description' => 'Complete shoe cleaning kit with brush, solution, and cloth.',
            'base_price' => 150000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $products->id,
            'type' => 'product',
            'name' => 'Protector Spray',
            'slug' => 'protector-spray',
            'description' => 'Water and stain protector spray for all shoe types.',
            'base_price' => 85000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $products->id,
            'type' => 'product',
            'name' => 'Shoe Tree (Pair)',
            'slug' => 'shoe-tree-pair',
            'description' => 'Cedar wood shoe tree to maintain shoe shape.',
            'base_price' => 120000,
            'is_active' => true,
        ]);
    }
}
