<?php

namespace Database\Seeders;

use App\Models\DeliveryZone;
use Illuminate\Database\Seeder;

class DeliveryZoneSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryZone::create([
            'name' => 'Zone 1 - Free (0-5 km)',
            'min_distance_km' => 0,
            'max_distance_km' => 5,
            'fee' => 0,
            'is_active' => true,
        ]);

        DeliveryZone::create([
            'name' => 'Zone 2 (5-10 km)',
            'min_distance_km' => 5,
            'max_distance_km' => 10,
            'fee' => 5000,
            'is_active' => true,
        ]);

        DeliveryZone::create([
            'name' => 'Zone 3 (10-15 km)',
            'min_distance_km' => 10,
            'max_distance_km' => 15,
            'fee' => 10000,
            'is_active' => true,
        ]);

        DeliveryZone::create([
            'name' => 'Zone 4 (15-20 km)',
            'min_distance_km' => 15,
            'max_distance_km' => 20,
            'fee' => 15000,
            'is_active' => true,
        ]);
    }
}
