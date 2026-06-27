<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\BookingService;
use App\Services\ContractService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Vehicles
        $avanza = Vehicle::create([
            'brand'         => 'Toyota',
            'model'         => 'Avanza Veloz',
            'year'          => 2023,
            'color'         => 'Hitam Metalik',
            'license_plate' => 'D 1945 VZ',
            'transmission'  => 'manual',
            'seat_capacity' => 7,
            'fuel_type'     => 'gasoline',
            'price_per_day' => 350000,
            'status'        => 'available',
        ]);

        $brio = Vehicle::create([
            'brand'         => 'Honda',
            'model'         => 'Brio RS',
            'year'          => 2022,
            'color'         => 'Merah',
            'license_plate' => 'D 1088 RS',
            'transmission'  => 'automatic',
            'seat_capacity' => 5,
            'fuel_type'     => 'gasoline',
            'price_per_day' => 250000,
            'status'        => 'available',
        ]);

        $pajero = Vehicle::create([
            'brand'         => 'Mitsubishi',
            'model'         => 'Pajero Sport',
            'year'          => 2021,
            'color'         => 'Putih',
            'license_plate' => 'D 404 PJ',
            'transmission'  => 'automatic',
            'seat_capacity' => 7,
            'fuel_type'     => 'diesel',
            'price_per_day' => 750000,
            'status'        => 'available',
        ]);

        $zenix = Vehicle::create([
            'brand'         => 'Toyota',
            'model'         => 'Innova Zenix Hybrid',
            'year'          => 2023,
            'color'         => 'Abu-abu',
            'license_plate' => 'D 999 ZX',
            'transmission'  => 'automatic',
            'seat_capacity' => 7,
            'fuel_type'     => 'hybrid',
            'price_per_day' => 600000,
            'status'        => 'rented',
        ]);

        $ioniq = Vehicle::create([
            'brand'         => 'Hyundai',
            'model'         => 'Ioniq 5',
            'year'          => 2022,
            'color'         => 'Silver',
            'license_plate' => 'D 1105 EV',
            'transmission'  => 'automatic',
            'seat_capacity' => 5,
            'fuel_type'     => 'electric',
            'price_per_day' => 900000,
            'status'        => 'maintenance',
        ]);

        $alphard = Vehicle::create([
            'brand'         => 'Toyota',
            'model'         => 'Alphard SC',
            'year'          => 2020,
            'color'         => 'Putih Mutiara',
            'license_plate' => 'D 1 AL',
            'transmission'  => 'automatic',
            'seat_capacity' => 7,
            'fuel_type'     => 'gasoline',
            'price_per_day' => 1500000,
            'status'        => 'rented',
        ]);

        // 2. Create Customers
        $customer1 = User::create([
            'name'       => 'Budi Santoso',
            'email'      => 'budi@example.com',
            'password'   => Hash::make('password'),
            'phone'      => '081234567890',
            'address'    => 'Jl. Buah Batu No. 45, Bandung',
            'nik'        => '3273012345678901',
            'joined_at'  => now()->subMonths(3),
            'is_active'  => true,
        ]);
        $customer1->assignRole('customer');

        $customer2 = User::create([
            'name'       => 'Ani Wijaya',
            'email'      => 'ani@example.com',
            'password'   => Hash::make('password'),
            'phone'      => '087788990011',
            'address'    => 'Jl. Dago Elok No. 12, Bandung',
            'nik'        => '3273012345678902',
            'joined_at'  => now()->subMonths(2),
            'is_active'  => true,
        ]);
        $customer2->assignRole('customer');

        $customer3 = User::create([
            'name'       => 'Siti Aminah',
            'email'      => 'siti@example.com',
            'password'   => Hash::make('password'),
            'phone'      => '081987654321',
            'address'    => 'Jl. Pasteur No. 8, Bandung',
            'nik'        => '3273012345678903',
            'joined_at'  => now()->subMonths(1),
            'is_active'  => true,
        ]);
        $customer3->assignRole('customer');

        // Get admin user for log recording/booking fields
        $admin = User::role('admin')->first() ?? User::role('owner')->first();
        $adminId = $admin ? $admin->id : 1;

        // 3. Create Bookings & Contracts
        // Setup years/months for sequence calculations
        $year = now()->year;

        // A. Completed Booking (Past Month) - Avanza (but we keep it available now)
        $pastStart = Carbon::now()->subMonths(1)->startOfMonth()->addDays(5)->startOfDay();
        $pastEnd   = Carbon::now()->subMonths(1)->startOfMonth()->addDays(9)->startOfDay();
        $days      = (int) $pastStart->diffInDays($pastEnd) + 1;
        $totalPrice = $days * $avanza->price_per_day;

        $bookingCompleted = Booking::create([
            'booking_number'   => 'BK-' . $year . '-001',
            'vehicle_id'       => $avanza->id,
            'user_id'          => $customer1->id,
            'customer_name'    => $customer1->name,
            'customer_phone'   => $customer1->phone,
            'customer_email'   => $customer1->email,
            'customer_nik'     => $customer1->nik,
            'customer_address' => $customer1->address,
            'start_date'       => $pastStart->toDateString(),
            'end_date'         => $pastEnd->toDateString(),
            'total_days'       => $days,
            'price_per_day'    => $avanza->price_per_day,
            'total_price'      => $totalPrice,
            'status'           => 'completed',
        ]);

        RentalContract::create([
            'contract_number'    => 'KTR-' . $year . '-001',
            'booking_id'         => $bookingCompleted->id,
            'status'             => 'closed',
            'agreed_return_date' => $pastEnd->toDateString(),
            'actual_return_date' => $pastEnd->toDateString(),
            'late_days'          => 0,
            'late_fee_per_day'   => 100000,
            'total_late_fee'     => 0,
            'signed_at'          => $pastStart->toDateTimeString(),
            'closed_at'          => $pastEnd->toDateTimeString(),
        ]);

        // B. Active Booking (Currently running) - Zenix
        $activeStart = Carbon::now()->subDays(2)->startOfDay();
        $activeEnd   = Carbon::now()->addDays(3)->startOfDay();
        $daysActive  = (int) $activeStart->diffInDays($activeEnd) + 1;
        $totalActive = $daysActive * $zenix->price_per_day;

        $bookingActive = Booking::create([
            'booking_number'   => 'BK-' . $year . '-002',
            'vehicle_id'       => $zenix->id,
            'user_id'          => $customer2->id,
            'customer_name'    => $customer2->name,
            'customer_phone'   => $customer2->phone,
            'customer_email'   => $customer2->email,
            'customer_nik'     => $customer2->nik,
            'customer_address' => $customer2->address,
            'start_date'       => $activeStart->toDateString(),
            'end_date'         => $activeEnd->toDateString(),
            'total_days'       => $daysActive,
            'price_per_day'    => $zenix->price_per_day,
            'total_price'      => $totalActive,
            'status'           => 'active',
        ]);

        RentalContract::create([
            'contract_number'    => 'KTR-' . $year . '-002',
            'booking_id'         => $bookingActive->id,
            'status'             => 'confirmed', // Confirmed/Aktif
            'agreed_return_date' => $activeEnd->toDateString(),
            'late_fee_per_day'   => 100000,
            'signed_at'          => $activeStart->toDateTimeString(),
        ]);

        // C. Overdue Booking/Contract (Past agreed date but not returned) - Alphard
        $overdueStart = Carbon::now()->subDays(6)->startOfDay();
        $overdueEnd   = Carbon::now()->subDays(3)->startOfDay(); // Overdue by 3 days relative to today
        $daysOverdue  = (int) $overdueStart->diffInDays($overdueEnd) + 1;
        $totalOverdue = $daysOverdue * $alphard->price_per_day;

        $bookingOverdue = Booking::create([
            'booking_number'   => 'BK-' . $year . '-003',
            'vehicle_id'       => $alphard->id,
            'user_id'          => $customer3->id,
            'customer_name'    => $customer3->name,
            'customer_phone'   => $customer3->phone,
            'customer_email'   => $customer3->email,
            'customer_nik'     => $customer3->nik,
            'customer_address' => $customer3->address,
            'start_date'       => $overdueStart->toDateString(),
            'end_date'         => $overdueEnd->toDateString(),
            'total_days'       => $daysOverdue,
            'price_per_day'    => $alphard->price_per_day,
            'total_price'      => $totalOverdue,
            'status'           => 'active',
        ]);

        RentalContract::create([
            'contract_number'    => 'KTR-' . $year . '-003',
            'booking_id'         => $bookingOverdue->id,
            'status'             => 'confirmed', // Active
            'agreed_return_date' => $overdueEnd->toDateString(),
            'late_fee_per_day'   => 100000,
            'signed_at'          => $overdueStart->toDateTimeString(),
        ]);

        // D. Confirmed Booking starting tomorrow
        $tomorrowStart = Carbon::tomorrow()->startOfDay();
        $tomorrowEnd   = Carbon::tomorrow()->addDays(2)->startOfDay();
        $daysTom       = (int) $tomorrowStart->diffInDays($tomorrowEnd) + 1;
        $totalTom      = $daysTom * $brio->price_per_day;

        Booking::create([
            'booking_number'   => 'BK-' . $year . '-004',
            'vehicle_id'       => $brio->id,
            'user_id'          => $customer1->id,
            'customer_name'    => $customer1->name,
            'customer_phone'   => $customer1->phone,
            'customer_email'   => $customer1->email,
            'customer_nik'     => $customer1->nik,
            'customer_address' => $customer1->address,
            'start_date'       => $tomorrowStart->toDateString(),
            'end_date'         => $tomorrowEnd->toDateString(),
            'total_days'       => $daysTom,
            'price_per_day'    => $brio->price_per_day,
            'total_price'      => $totalTom,
            'status'           => 'confirmed',
        ]);
    }
}
