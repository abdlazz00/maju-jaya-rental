<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\ContractService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService  $bookingService,
        protected ContractService $contractService
    ) {}

    public function index(Request $request): Response
    {
        $filters  = $request->only(['status', 'search', 'date']);
        $bookings = $this->bookingService->list($filters, 15);

        return Inertia::render('bookings/pages/BookingList', [
            'bookings' => $bookings,
            'filters'  => $filters,
        ]);
    }

    public function create(): Response
    {
        $availableVehicles = \App\Models\Vehicle::where('status', 'available')
            ->orderBy('brand')
            ->orderBy('model')
            ->get(['id', 'brand', 'model', 'year', 'license_plate', 'price_per_day', 'transmission', 'seat_capacity']);

        return Inertia::render('bookings/pages/BookingForm', [
            'booking'           => null,
            'availableVehicles' => $availableVehicles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id'       => 'required|exists:vehicles,id',
            'customer_name'    => 'required|string|max:150',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'nullable|email|max:150',
            'customer_nik'     => 'nullable|string|max:20',
            'customer_address' => 'nullable|string',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'notes'            => 'nullable|string',
            'mode'             => 'required|in:customer,guest,walkin',
            'user_id'          => 'nullable|exists:users,id',
        ]);

        $booking = match ($data['mode']) {
            'customer' => $this->bookingService->createCustomerBooking(auth()->id(), $data),
            'guest'    => $this->bookingService->createGuestBooking($data),
            'walkin'   => $this->bookingService->createWalkInBooking(auth()->id(), $data),
        };

        // Auto-create contract synchronously
        $this->contractService->createForBooking($booking);

        // Notify owners and admins
        try {
            $recipients = \App\Models\User::role(['owner', 'admin'])->get();
            \Illuminate\Support\Facades\Notification::send($recipients, new \App\Notifications\NewBookingNotification($booking));
        } catch (\Throwable $e) {
            // Silence mailer/websocket errors in local tests or if Reverb isn't running
        }

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.bookings.show", $booking->id)
            ->with('success', "Booking {$booking->booking_number} berhasil dibuat. Kontrak otomatis diterbitkan.");
    }

    public function show(Booking $booking): Response
    {
        return Inertia::render('bookings/pages/BookingDetail', [
            'booking' => $this->bookingService->find($booking->id),
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $this->bookingService->updateStatus($booking, $request->status);

        return back()->with('success', 'Status booking berhasil diubah.');
    }
}
