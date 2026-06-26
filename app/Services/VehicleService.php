<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use App\Repositories\VehicleRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class VehicleService
{
    public const MAX_PHOTOS = 5;

    public function __construct(
        protected VehicleRepository $repo
    ) {}

    public function list(array $filters = [], int $perPage = 15)
    {
        return $this->repo->paginate($filters, $perPage);
    }

    public function find(int $id): Vehicle
    {
        return $this->repo->findById($id);
    }

    public function create(array $data, array $photos = []): Vehicle
    {
        if (count($photos) > self::MAX_PHOTOS) {
            throw ValidationException::withMessages([
                'photos' => 'Maksimal ' . self::MAX_PHOTOS . ' foto per kendaraan.',
            ]);
        }

        $vehicle = $this->repo->create($data);

        foreach ($photos as $index => $photo) {
            $this->storePhoto($vehicle, $photo, $index);
        }

        return $vehicle->load('photos');
    }

    public function update(Vehicle $vehicle, array $data, array $newPhotos = []): Vehicle
    {
        $existingCount = $this->repo->countPhotosByVehicle($vehicle->id);
        if ($existingCount + count($newPhotos) > self::MAX_PHOTOS) {
            throw ValidationException::withMessages([
                'photos' => 'Total foto tidak boleh melebihi ' . self::MAX_PHOTOS . ' foto.',
            ]);
        }

        $vehicle = $this->repo->update($vehicle, $data);

        foreach ($newPhotos as $index => $photo) {
            $this->storePhoto($vehicle, $photo, $existingCount + $index);
        }

        return $vehicle->load('photos');
    }

    public function delete(Vehicle $vehicle): void
    {
        $this->repo->delete($vehicle);
    }

    public function updateStatus(Vehicle $vehicle, string $status): Vehicle
    {
        $allowed = ['available', 'maintenance'];
        if (!in_array($status, $allowed)) {
            throw ValidationException::withMessages([
                'status' => 'Status tidak valid. Boleh: ' . implode(', ', $allowed),
            ]);
        }

        // Cannot manually set to 'rented' — that's done by the booking flow
        return $this->repo->update($vehicle, ['status' => $status]);
    }

    public function deletePhoto(VehiclePhoto $photo): void
    {
        Storage::disk('public')->delete($photo->photo_path);
        $this->repo->deletePhoto($photo);
    }

    private function storePhoto(Vehicle $vehicle, UploadedFile $file, int $order): void
    {
        $path = $file->store("vehicles/{$vehicle->id}", 'public');
        $this->repo->addPhoto($vehicle->id, $path, $order);
    }
}
