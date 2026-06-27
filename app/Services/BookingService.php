<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Repositories\BookingRepository;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        protected BookingRepository $repo
    ) {}

    public function list(array $filters = [], int $perPage = 15)
    {
        return $this->repo->paginate($filters, $perPage);
    }

    public function find(int $id): Booking
    {
        return $this->repo->findById($id);
    }

    /**
     * Generate booking number: BK-2026-001
     */
    public function generateBookingNumber(): string
    {
        $year = now()->year;
        $seq  = $this->repo->getNextSequence($year);
        return sprintf('BK-%d-%03d', $year, $seq);
    }

    /**
     * Validate vehicle availability for date range.
     * Throws ValidationException on failure.
     */
    public function validateAvailability(int $vehicleId, string $startDate, string $endDate, ?int $excludeBookingId = null): void
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

        if ($vehicle->status !== 'available') {
            throw ValidationException::withMessages([
                'vehicle_id' => "Kendaraan tidak tersedia (status: {$vehicle->status}).",
            ]);
        }

        if ($this->repo->hasOverlap($vehicleId, $startDate, $endDate, $excludeBookingId)) {
            throw ValidationException::withMessages([
                'start_date' => 'Kendaraan sudah dibooking pada rentang tanggal tersebut.',
            ]);
        }
    }

    /**
     * Create booking by logged-in customer.
     */
    public function createCustomerBooking(int $userId, array $data): Booking
    {
        $this->validateAvailability($data['vehicle_id'], $data['start_date'], $data['end_date']);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        [$totalDays, $totalPrice] = $this->calcTotals($vehicle->price_per_day, $data['start_date'], $data['end_date']);

        $booking = $this->repo->create(array_merge(
            $this->buildBookingData($vehicle, $data, $totalDays, $totalPrice),
            [
                'user_id'         => $userId,
                'status'          => 'confirmed',
                'booked_by_admin' => false,
            ]
        ));

        $vehicle->update(['status' => 'rented']);

        return $booking->load(['vehicle', 'user']);
    }

    /**
     * Create booking as guest (no user_id).
     */
    public function createGuestBooking(array $data): Booking
    {
        $this->validateAvailability($data['vehicle_id'], $data['start_date'], $data['end_date']);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        [$totalDays, $totalPrice] = $this->calcTotals($vehicle->price_per_day, $data['start_date'], $data['end_date']);

        $booking = $this->repo->create(array_merge(
            $this->buildBookingData($vehicle, $data, $totalDays, $totalPrice),
            [
                'user_id'         => null,
                'status'          => 'confirmed',
                'booked_by_admin' => false,
            ]
        ));

        $vehicle->update(['status' => 'rented']);

        return $booking->load('vehicle');
    }

    /**
     * Create walk-in booking by admin/owner.
     */
    public function createWalkInBooking(int $adminId, array $data): Booking
    {
        $this->validateAvailability($data['vehicle_id'], $data['start_date'], $data['end_date']);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        [$totalDays, $totalPrice] = $this->calcTotals($vehicle->price_per_day, $data['start_date'], $data['end_date']);

        $booking = $this->repo->create(array_merge(
            $this->buildBookingData($vehicle, $data, $totalDays, $totalPrice),
            [
                'user_id'         => $data['user_id'] ?? null,
                'status'          => 'confirmed',
                'booked_by_admin' => true,
                'admin_id'        => $adminId,
            ]
        ));

        $vehicle->update(['status' => 'rented']);

        return $booking->load(['vehicle', 'admin']);
    }

    /**
     * Transition booking status.
     *
     * Allowed transitions:
     *   confirmed → active
     *   confirmed → cancelled
     *   active    → completed
     *   active    → cancelled
     */
    public function updateStatus(Booking $booking, string $newStatus): Booking
    {
        $validTransitions = [
            'confirmed' => ['active', 'cancelled'],
            'active'    => ['completed', 'cancelled'],
        ];

        $current = $booking->status;
        $allowed = $validTransitions[$current] ?? [];

        if (!in_array($newStatus, $allowed)) {
            throw ValidationException::withMessages([
                'status' => "Tidak bisa mengubah status dari '{$current}' ke '{$newStatus}'.",
            ]);
        }

        $booking = $this->repo->update($booking, ['status' => $newStatus]);

        // Release vehicle when booking ends
        if (in_array($newStatus, ['completed', 'cancelled'])) {
            $booking->vehicle->update(['status' => 'available']);
        }

        // Close contract when booking is cancelled to prevent orphaned contracts
        if ($newStatus === 'cancelled' && $booking->contract && $booking->contract->status !== 'closed') {
            $booking->contract->update([
                'status'    => 'closed',
                'closed_at' => now(),
            ]);
        }

        return $booking->load(['vehicle', 'contract']);
    }

    // ─── Private helpers ─────────────────────────────────────────────────────

    private function calcTotals(float $pricePerDay, string $startDate, string $endDate): array
    {
        $start     = Carbon::parse($startDate);
        $end       = Carbon::parse($endDate);
        $totalDays = max(1, $start->diffInDays($end) + 1);
        return [$totalDays, $pricePerDay * $totalDays];
    }

    private function buildBookingData(Vehicle $vehicle, array $data, int $totalDays, float $totalPrice): array
    {
        return [
            'booking_number'   => $this->generateBookingNumber(),
            'vehicle_id'       => $vehicle->id,
            'customer_name'    => $data['customer_name'],
            'customer_phone'   => $data['customer_phone'],
            'customer_email'   => $data['customer_email'] ?? null,
            'customer_nik'     => $data['customer_nik'] ?? null,
            'customer_address' => $data['customer_address'] ?? null,
            'start_date'       => $data['start_date'],
            'end_date'         => $data['end_date'],
            'total_days'       => $totalDays,
            'price_per_day'    => $vehicle->price_per_day,
            'total_price'      => $totalPrice,
            'notes'            => $data['notes'] ?? null,
        ];
    }
}
