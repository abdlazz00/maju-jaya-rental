<?php

namespace App\Repositories;

use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VehicleRepository
{
    /**
     * Return paginated vehicles with optional filters.
     * Filters: status (string), search (searches brand/model/license_plate).
     */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Vehicle::withCount('photos')
            ->with('photos')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where(function ($query) use ($s) {
                    $query->where('brand', 'ilike', "%{$s}%")
                          ->orWhere('model', 'ilike', "%{$s}%")
                          ->orWhere('license_plate', 'ilike', "%{$s}%");
                })
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): Vehicle
    {
        return Vehicle::with('photos')->findOrFail($id);
    }

    public function create(array $data): Vehicle
    {
        return Vehicle::create($data);
    }

    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $vehicle->update($data);
        return $vehicle->fresh();
    }

    public function delete(Vehicle $vehicle): void
    {
        $vehicle->delete(); // soft delete
    }

    public function countPhotosByVehicle(int $vehicleId): int
    {
        return VehiclePhoto::where('vehicle_id', $vehicleId)->count();
    }

    public function addPhoto(int $vehicleId, string $photoPath, int $order): VehiclePhoto
    {
        return VehiclePhoto::create([
            'vehicle_id' => $vehicleId,
            'photo_path' => $photoPath,
            'order'      => $order,
        ]);
    }

    public function deletePhoto(VehiclePhoto $photo): void
    {
        $photo->delete();
    }

    public function findPhotoById(int $photoId): VehiclePhoto
    {
        return VehiclePhoto::findOrFail($photoId);
    }
}
