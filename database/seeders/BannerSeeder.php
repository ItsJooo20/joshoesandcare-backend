<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::create([
            'title' => 'Grand Opening - 20% Off All Services!',
            'image' => 'banners/grand-opening.jpg',
            'link' => null,
            'type' => 'promotion',
            'order' => 1,
            'is_active' => true,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(1),
        ]);

        Banner::create([
            'title' => 'Free Pickup for 3+ Shoes!',
            'image' => 'banners/free-pickup.jpg',
            'link' => null,
            'type' => 'promotion',
            'order' => 2,
            'is_active' => true,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(2),
        ]);

        Banner::create([
            'title' => 'How Our Shoe Cleaning Works',
            'image' => 'banners/how-it-works.jpg',
            'link' => null,
            'type' => 'information',
            'order' => 3,
            'is_active' => true,
        ]);
    }
}
