<?php

use App\Models\Booking;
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

function frontendAdmin(): User {
    $u = User::factory()->create(['is_active' => true]);
    $u->assignRole('admin');
    return $u;
}

function frontendCustomer(): User {
    $u = User::factory()->create(['is_active' => true]);
    $u->assignRole('customer');
    return $u;
}

// ─── Landing Page ───────────────────────────────────────────────────────────

test('home page loads with available vehicles', function () {
    // Create 3 available and 1 rented vehicle
    Vehicle::factory()->count(3)->create(['status' => 'available']);
    Vehicle::factory()->create(['status' => 'rented']);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('landing/pages/Home', false)
          ->has('vehicles', 3) // only available ones
          ->has('canLogin')
    );
});

test('home page shows zero vehicles when none available', function () {
    Vehicle::factory()->count(2)->create(['status' => 'rented']);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('landing/pages/Home', false)
          ->has('vehicles', 0)
    );
});

// ─── Admin Booking Pages ─────────────────────────────────────────────────────

test('admin booking list page shows bookings', function () {
    $admin   = frontendAdmin();
    $vehicle = Vehicle::factory()->create(['status' => 'available']);
    Booking::factory()->count(3)->create(['vehicle_id' => $vehicle->id]);

    $response = $this->actingAs($admin)->get('/admin/bookings');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('bookings/pages/BookingList', false)
          ->has('bookings')
          ->has('filters')
    );
});

test('admin booking form page loads with available vehicles', function () {
    $admin = frontendAdmin();
    Vehicle::factory()->count(2)->create(['status' => 'available']);
    Vehicle::factory()->create(['status' => 'maintenance']);

    $response = $this->actingAs($admin)->get('/admin/bookings/create');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('bookings/pages/BookingForm', false)
          ->has('availableVehicles', 2) // only available ones
          ->where('booking', null)
    );
});

test('admin booking detail shows booking info and contract', function () {
    $admin   = frontendAdmin();
    $vehicle = Vehicle::factory()->create(['status' => 'available']);
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id, 'status' => 'confirmed']);

    $response = $this->actingAs($admin)->get("/admin/bookings/{$booking->id}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('bookings/pages/BookingDetail', false)
          ->has('booking')
          ->where('booking.id', $booking->id)
          ->where('booking.customer_name', $booking->customer_name)
    );
});

// ─── Customer Portal ─────────────────────────────────────────────────────────

test('customer dashboard shows their bookings', function () {
    $customer = frontendCustomer();
    $vehicle  = Vehicle::factory()->create(['status' => 'available']);

    // 2 bookings for this customer
    Booking::factory()->count(2)->create([
        'vehicle_id' => $vehicle->id,
        'user_id'    => $customer->id,
    ]);

    // 1 booking for another customer (should not appear)
    $other = frontendCustomer();
    Booking::factory()->create(['vehicle_id' => $vehicle->id, 'user_id' => $other->id]);

    $response = $this->actingAs($customer)->get('/customer/dashboard');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('dashboard/pages/CustomerDashboard', false)
          ->has('bookings', 2)
    );
});

test('customer with no bookings sees empty dashboard', function () {
    $customer = frontendCustomer();

    $response = $this->actingAs($customer)->get('/customer/dashboard');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('dashboard/pages/CustomerDashboard', false)
          ->has('bookings', 0)
    );
});
