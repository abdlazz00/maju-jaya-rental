<?php

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    Role::firstOrCreate(['name' => 'owner']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'customer']);
});


function makeAdmin(): User
{
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('admin');
    return $admin;
}

function makeOwner(): User
{
    $owner = User::factory()->create(['is_active' => true]);
    $owner->assignRole('owner');
    return $owner;
}

function vehicleData(array $overrides = []): array
{
    return array_merge([
        'brand'         => 'Toyota',
        'model'         => 'Avanza',
        'year'          => 2022,
        'license_plate' => 'B 1234 ABC',
        'color'         => 'Putih',
        'transmission'  => 'manual',
        'seat_capacity' => 7,
        'fuel_type'     => 'gasoline',
        'price_per_day' => 350000,
    ], $overrides);
}

test('admin can view vehicle list', function () {
    $admin = makeAdmin();
    Vehicle::factory()->count(3)->create();

    $response = $this->actingAs($admin)->get('/admin/vehicles');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) =>
        $page->component('vehicles/pages/VehicleList', false)
             ->has('vehicles.data', 3)
    );
});

test('admin can create a vehicle without photos', function () {
    $admin = makeAdmin();

    $response = $this->actingAs($admin)->post('/admin/vehicles', vehicleData());

    $response->assertRedirect('/admin/vehicles');
    $this->assertDatabaseHas('vehicles', ['license_plate' => 'B 1234 ABC']);
});

test('admin can create a vehicle with up to 5 photos', function () {
    $admin = makeAdmin();
    // Use fake() without dimensions to avoid GD extension requirement
    $photos = collect(range(1, 5))->map(fn () =>
        UploadedFile::fake()->create('car.jpg', 100, 'image/jpeg')
    )->all();

    $response = $this->actingAs($admin)->post('/admin/vehicles', array_merge(
        vehicleData(['license_plate' => 'B 9999 XYZ']),
        ['photos' => $photos]
    ));

    $response->assertRedirect('/admin/vehicles');
    $vehicle = Vehicle::where('license_plate', 'B 9999 XYZ')->first();
    expect($vehicle->photos()->count())->toBe(5);
});

test('creating a vehicle with more than 5 photos returns validation error', function () {
    $admin = makeAdmin();
    $photos = collect(range(1, 6))->map(fn () =>
        UploadedFile::fake()->create('car.jpg', 100, 'image/jpeg')
    )->all();

    $response = $this->actingAs($admin)->post('/admin/vehicles', array_merge(
        vehicleData(['license_plate' => 'B 8888 ERR']),
        ['photos' => $photos]
    ));

    // Laravel validation catches max:5 on the photos array
    $response->assertSessionHasErrors('photos');
});

test('admin can view vehicle detail', function () {
    $admin = makeAdmin();
    $vehicle = Vehicle::factory()->create();

    $response = $this->actingAs($admin)->get("/admin/vehicles/{$vehicle->id}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) =>
        $page->component('vehicles/pages/VehicleDetail', false)
             ->where('vehicle.id', $vehicle->id)
    );
});

test('admin can update a vehicle', function () {
    $admin = makeAdmin();
    $vehicle = Vehicle::factory()->create(['brand' => 'Honda']);

    $response = $this->actingAs($admin)->put("/admin/vehicles/{$vehicle->id}", vehicleData([
        'license_plate' => $vehicle->license_plate,
        'brand'         => 'Suzuki',
    ]));

    $response->assertRedirect("/admin/vehicles/{$vehicle->id}");
    expect($vehicle->fresh()->brand)->toBe('Suzuki');
});

test('admin can soft delete a vehicle', function () {
    $admin = makeAdmin();
    $vehicle = Vehicle::factory()->create();

    $response = $this->actingAs($admin)->delete("/admin/vehicles/{$vehicle->id}");

    $response->assertRedirect('/admin/vehicles');
    $this->assertSoftDeleted('vehicles', ['id' => $vehicle->id]);
});

test('admin can toggle vehicle status between available and maintenance', function () {
    $admin = makeAdmin();
    $vehicle = Vehicle::factory()->create(['status' => 'available']);

    $response = $this->actingAs($admin)->patch("/admin/vehicles/{$vehicle->id}/status", [
        'status' => 'maintenance',
    ]);

    $response->assertRedirect();
    expect($vehicle->fresh()->status)->toBe('maintenance');
});

test('admin can delete a vehicle photo', function () {
    $admin = makeAdmin();
    $vehicle = Vehicle::factory()->create();
    $photo = VehiclePhoto::create([
        'vehicle_id' => $vehicle->id,
        'photo_path' => 'vehicles/1/test.jpg',
        'order'      => 0,
    ]);

    $response = $this->actingAs($admin)->delete("/admin/vehicles/photos/{$photo->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('vehicle_photos', ['id' => $photo->id]);
});

test('customer cannot access vehicle management', function () {
    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $response = $this->actingAs($customer)->get('/admin/vehicles');

    $response->assertStatus(403);
});

test('owner can also access vehicle management', function () {
    $owner = makeOwner();

    $response = $this->actingAs($owner)->get('/admin/vehicles');

    $response->assertStatus(200);
});
