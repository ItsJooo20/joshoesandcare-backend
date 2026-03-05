<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@joshoesandcare.com'],
            [
                'name' => 'Admin JoShoesAndCare',
                'password' => 'password',
                'phone' => '081234567890',
            ]
        );
        $admin->assignRole('admin');

        $owner = User::firstOrCreate(
            ['email' => 'owner@joshoesandcare.com'],
            [
                'name' => 'Owner JoShoesAndCare',
                'password' => 'password',
                'phone' => '081234567891',
            ]
        );
        $owner->assignRole('owner');

        $staff = User::firstOrCreate(
            ['email' => 'staff@joshoesandcare.com'],
            [
                'name' => 'Staff JoShoesAndCare',
                'password' => 'password',
                'phone' => '081234567892',
            ]
        );
        $staff->assignRole('staff');
    }
}
