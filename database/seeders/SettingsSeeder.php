<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'rental_name' => 'Maju Jaya Rental',
            'rental_logo' => null,
            'rental_address' => 'Jl. Raya Utama No. 100, Jakarta Pusat',
            'rental_phone' => '021-5551234',
            'late_fee_per_day' => '50000.00', // Flat IDR 50.000 per hari denda keterlambatan
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
