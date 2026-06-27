<?php

namespace App\Repositories;

use App\Models\RentalContract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContractRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return RentalContract::with(['booking.vehicle', 'booking.user', 'booking.admin'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->whereHas('booking', fn ($bq) =>
                    $bq->where('contract_number', 'ilike', "%{$s}%")
                       ->orWhere('customer_name',  'ilike', "%{$s}%")
                       ->orWhere('booking_number', 'ilike', "%{$s}%")
                )
                ->orWhere('contract_number', 'ilike', "%{$s}%")
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): RentalContract
    {
        return RentalContract::create($data);
    }

    public function findById(int $id): RentalContract
    {
        return RentalContract::with(['booking.vehicle', 'booking.user', 'documents'])->findOrFail($id);
    }

    public function findByBookingId(int $bookingId): ?RentalContract
    {
        return RentalContract::where('booking_id', $bookingId)->first();
    }

    public function update(RentalContract $contract, array $data): RentalContract
    {
        $contract->update($data);
        return $contract->fresh();
    }

    /**
     * Returns next sequential number for contract numbers within a given year.
     */
    public function getNextSequence(int $year): int
    {
        $count = RentalContract::whereYear('created_at', $year)->count();
        return $count + 1;
    }
}
