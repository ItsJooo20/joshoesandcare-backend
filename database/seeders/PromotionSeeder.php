<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        Promotion::create([
            'code' => 'CLEAN3FREE',
            'name' => 'Free Delivery for 3+ Shoes',
            'description' => 'Get free delivery when you bring 3 or more shoes within 10km.',
            'type' => 'free_delivery',
            'value' => 0,
            'conditions' => [
                'min_items' => 3,
                'max_distance_km' => 10,
            ],
            'usage_limit' => 100,
            'used_count' => 0,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(3),
            'is_active' => true,
        ]);

        Promotion::create([
            'code' => 'NEAR15',
            'name' => 'Nearby Delivery Discount',
            'description' => 'Get Rp 10,000 off delivery for locations within 15km.',
            'type' => 'delivery_discount_fixed',
            'value' => 10000,
            'conditions' => [
                'max_distance_km' => 15,
            ],
            'usage_limit' => 200,
            'used_count' => 0,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(6),
            'is_active' => true,
        ]);

        Promotion::create([
            'code' => 'DEEP20',
            'name' => '20% Off Deep Cleaning',
            'description' => 'Get 20% discount on all deep cleaning services.',
            'type' => 'percentage_discount',
            'value' => 20,
            'conditions' => [
                'applicable_categories' => [3], // Deep Cleaning category ID
            ],
            'usage_limit' => 50,
            'used_count' => 0,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(2),
            'is_active' => true,
        ]);
    }
}
