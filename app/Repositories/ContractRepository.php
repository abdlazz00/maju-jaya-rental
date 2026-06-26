<?php

namespace App\Repositories;

use App\Models\RentalContract;

class ContractRepository
{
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
