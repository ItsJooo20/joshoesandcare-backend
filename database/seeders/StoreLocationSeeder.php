<?php

namespace Database\Seeders;

use App\Models\StoreLocation;
use Illuminate\Database\Seeder;

class StoreLocationSeeder extends Seeder
{
    public function run(): void
    {
        StoreLocation::create([
            'name' => 'JoShoesAndCare - Main Store',
            'address' => 'Jl. Kebayoran Baru No. 10, Jakarta Selatan',
            'province_id' => 1,
            'regency_id' => 1,
            'district_id' => 1,
            'village_id' => 1,
            'latitude' => -6.2440790,
            'longitude' => 106.7900860,
            'max_delivery_distance_km' => 20,
            'is_active' => true,
        ]);
    }
}
