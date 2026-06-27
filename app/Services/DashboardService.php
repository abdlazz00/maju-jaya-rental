<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\RentalContract;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Get statistics for the Owner Dashboard.
     */
    public function getOwnerStats(): array
    {
        // 1. Total Revenue: total_price of non-cancelled bookings + total_late_fee of contracts
        $bookingRevenue  = Booking::whereNotIn('status', ['cancelled'])->sum('total_price');
        $contractLateFee = RentalContract::sum('total_late_fee');
        $totalRevenue    = (float) ($bookingRevenue + $contractLateFee);

        // 2. Active Bookings: confirmed or active
        $activeBookingsCount = Booking::whereIn('status', ['confirmed', 'active'])->count();

        // 3. Running Vehicles: rented status
        $runningVehiclesCount = Vehicle::where('status', 'rented')->count();

        // 4. Monthly Revenue (Past 12 Months)
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd   = Carbon::now()->subMonths($i)->endOfMonth();

            $mBRev = Booking::whereNotIn('status', ['cancelled'])
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total_price');

            $mCRev = RentalContract::whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total_late_fee');

            $monthlyRevenue[] = [
                'month'   => $monthStart->translatedFormat('M Y'),
                'revenue' => (float) ($mBRev + $mCRev),
            ];
        }

        // 5. Busiest Vehicles (Top 5)
        $busiestVehicles = Vehicle::withTrashed()
            ->withCount(['bookings' => function ($q) {
                $q->whereNotIn('status', ['cancelled']);
            }])
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get(['id', 'brand', 'model', 'license_plate', 'bookings_count']);

        $totalLateFeeCollected = (float) RentalContract::where('status', 'closed')
            ->where('total_late_fee', '>', 0)
            ->sum('total_late_fee');

        return [
            'total_revenue'             => $totalRevenue,
            'active_bookings_count'     => $activeBookingsCount,
            'running_vehicles_count'    => $runningVehiclesCount,
            'monthly_revenue'           => $monthlyRevenue,
            'busiest_vehicles'          => $busiestVehicles,
            'total_late_fee_collected'  => $totalLateFeeCollected,
        ];
    }

    /**
     * Get statistics for the Admin Dashboard.
     */
    public function getAdminStats(): array
    {
        $today = Carbon::today()->toDateString();

        // 1. Today's Bookings (bookings starting today)
        $todayBookingsCount = Booking::whereDate('start_date', $today)
            ->whereNotIn('status', ['cancelled'])
            ->count();

        // 2. Running Contracts (contracts where status is confirmed / active)
        $runningContractsCount = RentalContract::where('status', 'confirmed')->count();

        // 3. Available Vehicles
        $availableVehiclesCount = Vehicle::where('status', 'available')->count();

        // 4. Overdue Contracts (status = confirmed, agreed_return_date < today)
        $overdueContracts = RentalContract::with(['booking.vehicle'])
            ->where('status', 'confirmed')
            ->whereDate('agreed_return_date', '<', $today)
            ->get();

        $overdueList = $overdueContracts->map(function ($contract) {
            $agreed = Carbon::parse($contract->agreed_return_date);
            $lateDays = max(0, $agreed->diffInDays(Carbon::today()));
            return [
                'id'              => $contract->id,
                'contract_number' => $contract->contract_number,
                'customer_name'   => $contract->booking->customer_name,
                'customer_phone'  => $contract->booking->customer_phone,
                'vehicle_name'    => $contract->booking->vehicle->brand . ' ' . $contract->booking->vehicle->model,
                'license_plate'   => $contract->booking->vehicle->license_plate,
                'agreed_date'     => $contract->agreed_return_date->toDateString(),
                'late_days'       => $lateDays,
            ];
        });

        return [
            'today_bookings_count'   => $todayBookingsCount,
            'running_contracts_count'=> $runningContractsCount,
            'available_vehicles_count'=> $availableVehiclesCount,
            'overdue_contracts'      => $overdueList,
        ];
    }
}
