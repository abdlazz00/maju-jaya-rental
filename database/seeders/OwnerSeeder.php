<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner@majujayarental.com'],
            [
                'name' => 'Owner Maju Jaya',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'address' => 'Jl. Maju Jaya No. 1, Jakarta',
                'is_active' => true,
                'joined_at' => now(),
            ]
        );

        $owner->assignRole('owner');
    }
}
