<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        static $counter = 0;
        $counter++;

        return [
            'brand'         => $this->faker->randomElement(['Toyota', 'Honda', 'Suzuki', 'Daihatsu', 'Mitsubishi']),
            'model'         => $this->faker->randomElement(['Avanza', 'Brio', 'Ertiga', 'Xenia', 'Pajero']),
            'year'          => $this->faker->numberBetween(2015, 2024),
            'license_plate' => 'B ' . $counter . str_pad($this->faker->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT) . ' ' . $this->faker->lexify('???'),
            'color'         => $this->faker->randomElement(['Putih', 'Hitam', 'Silver', 'Merah', 'Biru']),
            'transmission'  => $this->faker->randomElement(['manual', 'automatic']),
            'seat_capacity' => $this->faker->randomElement([5, 7, 8]),
            'fuel_type'     => $this->faker->randomElement(['gasoline', 'diesel']),
            'price_per_day' => $this->faker->randomElement([200000, 300000, 350000, 500000, 750000]),
            'status'        => 'available',
        ];
    }
}
