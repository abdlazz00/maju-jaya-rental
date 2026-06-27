<?php

namespace Database\Factories;

use App\Models\RentalContract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RentalContract>
 */
class RentalContractFactory extends Factory
{
    protected $model = RentalContract::class;

    public function definition(): array
    {
        static $counter = 0;
        $counter++;

        return [
            'contract_number'    => sprintf('KTR-%d-%03d', now()->year, $counter),
            'booking_id'         => null, // Provide in factory call
            'status'             => 'pending',
            'agreed_return_date' => now()->addDays(3)->toDateString(),
            'actual_return_date' => null,
            'late_days'          => 0,
            'late_fee_per_day'   => 50000,
            'total_late_fee'     => 0,
            'signed_at'          => null,
            'closed_at'          => null,
        ];
    }
}
