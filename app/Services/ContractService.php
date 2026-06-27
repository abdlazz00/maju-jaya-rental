<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\RentalContract;
use App\Models\Setting;
use App\Repositories\ContractRepository;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class ContractService
{
    public function __construct(
        protected ContractRepository $repo
    ) {}

    // ─── Number Generation ────────────────────────────────────────────────────

    /**
     * Generate contract number: KTR-2026-001
     */
    public function generateContractNumber(): string
    {
        $year = now()->year;
        $seq  = $this->repo->getNextSequence($year);
        return sprintf('KTR-%d-%03d', $year, $seq);
    }

    // ─── Creation ─────────────────────────────────────────────────────────────

    /**
     * Auto-create contract when booking is confirmed.
     * Called synchronously from BookingController after booking creation.
     */
    public function createForBooking(Booking $booking): RentalContract
    {
        $lateFeePerDay = (float) Setting::getValue('late_fee_per_day', 0);

        return $this->repo->create([
            'contract_number'    => $this->generateContractNumber(),
            'booking_id'         => $booking->id,
            'status'             => 'pending',
            'agreed_return_date' => $booking->end_date,
            'late_fee_per_day'   => $lateFeePerDay,
        ]);
    }

    // ─── Queries ──────────────────────────────────────────────────────────────

    public function list(array $filters = [], int $perPage = 15)
    {
        return $this->repo->paginate($filters, $perPage);
    }

    public function find(int $id): RentalContract
    {
        return $this->repo->findById($id);
    }

    public function findByBooking(int $bookingId): ?RentalContract
    {
        return $this->repo->findByBookingId($bookingId);
    }

    // ─── Status Transitions ───────────────────────────────────────────────────

    /**
     * Status flow:
     *   pending   → confirmed  (kontrak ditandatangani / booking diaktifkan)
     *   confirmed → returned   (kendaraan dikembalikan, actual_return_date diisi)
     *   returned  → closed     (denda sudah dihitung, kontrak ditutup)
     *
     * Catatan: pembatalan booking tidak menutup kontrak melalui flow ini.
     */
    public function updateStatus(RentalContract $contract, string $newStatus, array $extra = []): RentalContract
    {
        $validTransitions = [
            'pending'   => ['confirmed'],
            'confirmed' => ['returned'],
            'returned'  => ['closed'],
        ];

        $current = $contract->status;
        if (!in_array($newStatus, $validTransitions[$current] ?? [])) {
            throw ValidationException::withMessages([
                'status' => "Tidak bisa mengubah status kontrak dari '{$current}' ke '{$newStatus}'.",
            ]);
        }

        $updateData = ['status' => $newStatus];

        if ($newStatus === 'confirmed') {
            $updateData['signed_at'] = now();
        }

        if ($newStatus === 'returned') {
            $actualReturn = $extra['actual_return_date'] ?? now()->toDateString();
            $updateData['actual_return_date'] = $actualReturn;
            // Calculate late days and fee
            [$lateDays, $totalLateFee] = $this->calculateLateFee($contract, $actualReturn);
            $updateData['late_days']      = $lateDays;
            $updateData['total_late_fee'] = $totalLateFee;
        }

        if ($newStatus === 'closed') {
            $updateData['closed_at'] = now();
        }

        return $this->repo->update($contract, $updateData);
    }

    // ─── Late Fee Calculation ─────────────────────────────────────────────────

    /**
     * Calculate late days and total late fee.
     * Late = actual_return_date > agreed_return_date.
     */
    public function calculateLateFee(RentalContract $contract, string $actualReturnDate): array
    {
        $agreed = Carbon::parse($contract->agreed_return_date);
        $actual = Carbon::parse($actualReturnDate);

        $lateDays = max(0, $agreed->diffInDays($actual, false));

        if ($lateDays <= 0) {
            return [0, 0.0];
        }

        $totalLateFee = $lateDays * (float) $contract->late_fee_per_day;
        return [$lateDays, $totalLateFee];
    }
}
