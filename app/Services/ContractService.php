<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\RentalContract;
use App\Models\Setting;
use App\Repositories\ContractRepository;

class ContractService
{
    public function __construct(
        protected ContractRepository $repo
    ) {}

    /**
     * Generate contract number: KTR-2026-001
     */
    public function generateContractNumber(): string
    {
        $year = now()->year;
        $seq  = $this->repo->getNextSequence($year);
        return sprintf('KTR-%d-%03d', $year, $seq);
    }

    /**
     * Auto-create contract when booking is confirmed.
     * Called synchronously from BookingController immediately after booking creation.
     */
    public function createForBooking(Booking $booking): RentalContract
    {
        // Read late fee per day from system settings (default 0 if not configured)
        $lateFeePerDay = (float) Setting::getValue('late_fee_per_day', 0);

        return $this->repo->create([
            'contract_number'    => $this->generateContractNumber(),
            'booking_id'         => $booking->id,
            'status'             => 'pending',
            'agreed_return_date' => $booking->end_date,
            'late_fee_per_day'   => $lateFeePerDay,
        ]);
    }

    public function find(int $id): RentalContract
    {
        return $this->repo->findById($id);
    }

    public function findByBooking(int $bookingId): ?RentalContract
    {
        return $this->repo->findByBookingId($bookingId);
    }
}
