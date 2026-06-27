<?php

use App\Models\Booking;
use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'owner']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'customer']);
});

// ─── Helpers ─────────────────────────────────────────────────────────────────

function adminUser(): User
{
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('admin');
    return $admin;
}

function availableVehicle(): Vehicle
{
    return Vehicle::factory()->create([
        'status'        => 'available',
        'price_per_day' => 300000,
    ]);
}

function walkinPayload(Vehicle $vehicle, array $overrides = []): array
{
    return array_merge([
        'vehicle_id'       => $vehicle->id,
        'customer_name'    => 'Budi Santoso',
        'customer_phone'   => '081234567890',
        'customer_email'   => 'budi@example.com',
        'customer_nik'     => '3273011234567890',
        'customer_address' => 'Jl. Merdeka No. 1',
        'start_date'       => now()->addDay()->toDateString(),
        'end_date'         => now()->addDays(3)->toDateString(),
        'notes'            => null,
        'mode'             => 'walkin',
    ], $overrides);
}

// ─── Tests ───────────────────────────────────────────────────────────────────

test('admin can view booking list page', function () {
    $admin = adminUser();

    $response = $this->actingAs($admin)->get('/admin/bookings');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('bookings/pages/BookingList', false)
    );
});

test('admin can create a walk-in booking', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();

    $response = $this->actingAs($admin)->post('/admin/bookings', walkinPayload($vehicle));

    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'vehicle_id'      => $vehicle->id,
        'customer_name'   => 'Budi Santoso',
        'status'          => 'confirmed',
        'booked_by_admin' => true,
    ]);
});

test('contract is auto-created when booking is confirmed', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();

    $this->actingAs($admin)->post('/admin/bookings', walkinPayload($vehicle));

    $booking = Booking::where('customer_name', 'Budi Santoso')->first();

    expect($booking)->not->toBeNull();
    expect($booking->contract)->not->toBeNull();
    expect($booking->contract->contract_number)->toMatch('/^KTR-\d{4}-\d{3}$/');
});

test('vehicle becomes rented after booking', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();

    $this->actingAs($admin)->post('/admin/bookings', walkinPayload($vehicle));

    expect($vehicle->fresh()->status)->toBe('rented');
});

test('booking number is generated in BK-YYYY-NNN format', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();

    $this->actingAs($admin)->post('/admin/bookings', walkinPayload($vehicle));

    $booking = Booking::first();
    expect($booking->booking_number)->toMatch('/^BK-\d{4}-\d{3}$/');
});

test('cannot book a vehicle that is not available', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();
    $vehicle->update(['status' => 'maintenance']);

    $response = $this->actingAs($admin)->post('/admin/bookings', walkinPayload($vehicle));

    $response->assertSessionHasErrors('vehicle_id');
    $this->assertDatabaseCount('bookings', 0);
});

test('cannot book a vehicle with overlapping dates', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();

    // Create first booking directly via factory (bypass service, vehicle stays available for overlap test)
    Booking::factory()->create([
        'vehicle_id' => $vehicle->id,
        'start_date' => now()->addDays(5)->toDateString(),
        'end_date'   => now()->addDays(10)->toDateString(),
        'status'     => 'confirmed',
    ]);

    // Attempt second overlapping booking (vehicle still 'available', only overlap check should fire)
    $response = $this->actingAs($admin)->post('/admin/bookings', walkinPayload($vehicle, [
        'start_date'    => now()->addDays(7)->toDateString(),
        'end_date'      => now()->addDays(12)->toDateString(),
        'customer_name' => 'Andi Wijaya',
    ]));

    $response->assertSessionHasErrors('start_date');
});


test('admin can view booking detail', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id]);

    $response = $this->actingAs($admin)->get("/admin/bookings/{$booking->id}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('bookings/pages/BookingDetail', false)
          ->where('booking.id', $booking->id)
    );
});

test('admin can transition booking from confirmed to active', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id, 'status' => 'confirmed']);

    $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'active']);

    expect($booking->fresh()->status)->toBe('active');
});

test('completing a booking releases the vehicle', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();
    $vehicle->update(['status' => 'rented']);
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id, 'status' => 'active']);

    $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'completed']);

    expect($booking->fresh()->status)->toBe('completed');
    expect($vehicle->fresh()->status)->toBe('available');
});

test('cancelling a confirmed booking releases the vehicle', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();
    $vehicle->update(['status' => 'rented']);
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id, 'status' => 'confirmed']);

    $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'cancelled']);

    expect($booking->fresh()->status)->toBe('cancelled');
    expect($vehicle->fresh()->status)->toBe('available');
});

test('invalid status transition is rejected', function () {
    $admin   = adminUser();
    $vehicle = availableVehicle();
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id, 'status' => 'completed']);

    $response = $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", [
        'status' => 'active',
    ]);

    $response->assertSessionHasErrors('status');
    expect($booking->fresh()->status)->toBe('completed');
});

test('customer cannot access booking management', function () {
    $customer = User::factory()->create(['is_active' => true]);
    $customer->assignRole('customer');

    $response = $this->actingAs($customer)->get('/admin/bookings');

    $response->assertStatus(403);
});

test('owner can also access booking management', function () {
    $owner = User::factory()->create(['is_active' => true]);
    $owner->assignRole('owner');

    $response = $this->actingAs($owner)->get('/owner/bookings');

    $response->assertStatus(200);
});
