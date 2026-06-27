<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use App\Services\VehicleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VehicleController extends Controller
{
    public function __construct(protected VehicleService $service) {}

    public function index(Request $request): Response
    {
        $filters = $request->only(['status', 'search']);
        $vehicles = $this->service->list($filters, 15);

        return Inertia::render('vehicles/pages/VehicleList', [
            'vehicles' => $vehicles,
            'filters'  => $filters,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('vehicles/pages/VehicleForm', [
            'vehicle' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'brand'             => 'required|string|max:100',
            'model'             => 'required|string|max:100',
            'year'              => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate'     => 'required|string|max:20|unique:vehicles',
            'color'             => 'required|string|max:50',
            'transmission'      => 'required|in:manual,automatic',
            'seat_capacity'     => 'required|integer|min:1|max:50',
            'fuel_type'         => 'required|in:gasoline,diesel,electric,hybrid',
            'luggage_capacity'  => 'nullable|integer|min:0',
            'vin'               => 'nullable|string|max:50',
            'engine_number'     => 'nullable|string|max:50',
            'stnk_number'       => 'nullable|string|max:50',
            'stnk_expired_date' => 'nullable|date',
            'price_per_day'     => 'required|numeric|min:0',
            'description'       => 'nullable|string',
            'photos'            => 'nullable|array|max:5',
            'photos.*'          => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $photos = $request->file('photos', []);
        unset($data['photos']);

        $this->service->create($data, $photos);

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.vehicles.index")
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle): Response
    {
        return Inertia::render('vehicles/pages/VehicleDetail', [
            'vehicle' => $vehicle->load('photos'),
        ]);
    }

    public function edit(Vehicle $vehicle): Response
    {
        return Inertia::render('vehicles/pages/VehicleForm', [
            'vehicle' => $vehicle->load('photos'),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $request->validate([
            'brand'             => 'required|string|max:100',
            'model'             => 'required|string|max:100',
            'year'              => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate'     => 'required|string|max:20|unique:vehicles,license_plate,' . $vehicle->id,
            'color'             => 'required|string|max:50',
            'transmission'      => 'required|in:manual,automatic',
            'seat_capacity'     => 'required|integer|min:1|max:50',
            'fuel_type'         => 'required|in:gasoline,diesel,electric,hybrid',
            'luggage_capacity'  => 'nullable|integer|min:0',
            'vin'               => 'nullable|string|max:50',
            'engine_number'     => 'nullable|string|max:50',
            'stnk_number'       => 'nullable|string|max:50',
            'stnk_expired_date' => 'nullable|date',
            'price_per_day'     => 'required|numeric|min:0',
            'description'       => 'nullable|string',
            'photos'            => 'nullable|array',
            'photos.*'          => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $photos = $request->file('photos', []);
        unset($data['photos']);

        $this->service->update($vehicle, $data, $photos);

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.vehicles.show", $vehicle->id)
            ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $this->service->delete($vehicle);

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.vehicles.index")
            ->with('success', 'Kendaraan berhasil dihapus.');
    }

    public function updateStatus(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:available,maintenance',
        ]);

        $this->service->updateStatus($vehicle, $request->status);

        return back()->with('success', 'Status kendaraan berhasil diubah.');
    }

    public function destroyPhoto(VehiclePhoto $photo): RedirectResponse
    {
        $this->service->deletePhoto($photo);

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function available(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $start = $request->start_date;
        $end   = $request->end_date;

        $vehicles = Vehicle::where('status', 'available')
            ->whereDoesntHave('bookings', function ($q) use ($start, $end) {
                $q->whereNotIn('status', ['cancelled'])
                  ->where(function ($q2) use ($start, $end) {
                      $q2->whereBetween('start_date', [$start, $end])
                         ->orWhereBetween('end_date', [$start, $end])
                         ->orWhere(function ($q3) use ($start, $end) {
                             $q3->where('start_date', '<=', $start)
                                ->where('end_date', '>=', $end);
                         });
                  });
            })
            ->orderBy('brand')
            ->orderBy('model')
            ->get(['id', 'brand', 'model', 'year', 'license_plate', 'price_per_day', 'transmission', 'seat_capacity']);

        return response()->json($vehicles);
    }
}
