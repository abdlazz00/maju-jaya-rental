<?php

namespace Database\Factories;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        static $counter = 0;
        $counter++;

        $start = Carbon::now()->addDays(rand(1, 30));
        $end   = $start->copy()->addDays(rand(1, 7));
        $days  = $start->diffInDays($end) + 1;
        $price = 350000;

        return [
            'booking_number'   => sprintf('BK-%d-%03d', now()->year, $counter),
            'vehicle_id'       => null, // must be set in factory call
            'user_id'          => null,
            'customer_name'    => fake()->name(),
            'customer_phone'   => '08' . fake()->numerify('#########'),
            'customer_email'   => fake()->safeEmail(),
            'customer_nik'     => fake()->numerify('################'),
            'customer_address' => fake()->address(),
            'start_date'       => $start->toDateString(),
            'end_date'         => $end->toDateString(),
            'total_days'       => $days,
            'price_per_day'    => $price,
            'total_price'      => $price * $days,
            'status'           => 'confirmed',
            'booked_by_admin'  => false,
        ];
    }
}
