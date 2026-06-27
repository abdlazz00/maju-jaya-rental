<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BookingRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Booking::with(['vehicle', 'user', 'admin', 'contract'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where(function ($query) use ($s) {
                    $query->where('booking_number', 'ilike', "%{$s}%")
                          ->orWhere('customer_name', 'ilike', "%{$s}%")
                          ->orWhere('customer_phone', 'ilike', "%{$s}%");
                })
            )
            ->when($filters['date'] ?? null, fn ($q, $d) =>
                $q->whereDate('start_date', '<=', $d)->whereDate('end_date', '>=', $d)
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): Booking
    {
        return Booking::with(['vehicle', 'user', 'admin', 'contract.documents'])->findOrFail($id);
    }

    public function findByNumber(string $number): Booking
    {
        return Booking::with(['vehicle', 'user', 'contract'])
            ->where('booking_number', $number)
            ->firstOrFail();
    }

    public function create(array $data): Booking
    {
        return Booking::create($data);
    }

    public function update(Booking $booking, array $data): Booking
    {
        $booking->update($data);
        return $booking->fresh();
    }

    /**
     * Returns next sequential number for booking numbers within a given year.
     */
    public function getNextSequence(int $year): int
    {
        $count = Booking::withTrashed()->whereYear('created_at', $year)->count();
        return $count + 1;
    }

    /**
     * Checks if a vehicle already has a non-cancelled booking overlapping the date range.
     */
    public function hasOverlap(int $vehicleId, string $startDate, string $endDate, ?int $excludeId = null): bool
    {
        return Booking::where('vehicle_id', $vehicleId)
            ->whereNotIn('status', ['cancelled'])
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function ($q2) use ($startDate, $endDate) {
                      $q2->where('start_date', '<=', $startDate)
                         ->where('end_date', '>=', $endDate);
                  });
            })
            ->exists();
    }
}
