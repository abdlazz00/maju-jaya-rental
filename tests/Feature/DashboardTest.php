<?php

use App\Models\Booking;
use App\Models\RentalContract;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'owner']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'customer']);
});

// ─── Helpers ─────────────────────────────────────────────────────────────────

function dashboardOwner(): User
{
    $owner = User::factory()->create(['is_active' => true]);
    $owner->assignRole('owner');
    return $owner;
}

function dashboardAdmin(): User
{
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('admin');
    return $admin;
}

// ─── Tests ───────────────────────────────────────────────────────────────────

test('owner can access dashboard with correct statistical structure', function () {
    $owner = dashboardOwner();

    // Create some data
    $vehicle = Vehicle::factory()->create(['status' => 'rented']);
    Booking::factory()->create([
        'vehicle_id'  => $vehicle->id,
        'status'      => 'active',
        'total_price' => 1500000,
    ]);

    $response = $this->actingAs($owner)->get('/owner/dashboard');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('dashboard/pages/OwnerDashboard', false)
          ->has('stats.total_revenue')
          ->has('stats.active_bookings_count')
          ->has('stats.running_vehicles_count')
          ->has('stats.monthly_revenue')
          ->has('stats.busiest_vehicles')
    );
});

test('admin can access dashboard with correct daily structure and overdue alert list', function () {
    $admin = dashboardAdmin();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('dashboard/pages/AdminDashboard', false)
          ->has('stats.today_bookings_count')
          ->has('stats.running_contracts_count')
          ->has('stats.available_vehicles_count')
          ->has('stats.overdue_contracts')
    );
});

test('artisan command check-overdue detects overdue contracts and triggers notifications', function () {
    Notification::fake();

    $owner = dashboardOwner();
    $admin = dashboardAdmin();

    // Create an overdue contract
    $vehicle = Vehicle::factory()->create(['status' => 'rented']);
    $booking = Booking::factory()->create([
        'vehicle_id' => $vehicle->id,
        'end_date'   => now()->subDays(2)->toDateString(),
    ]);

    $contract = RentalContract::factory()->create([
        'booking_id'         => $booking->id,
        'status'             => 'confirmed', // Active
        'agreed_return_date' => now()->subDays(2)->toDateString(),
        'actual_return_date' => null,
    ]);

    // Run command
    $this->artisan('app:check-overdue')->assertExitCode(0);

    // Verify notification was sent
    Notification::assertSentTo(
        [$owner, $admin],
        \App\Notifications\UnitOverdueNotification::class
    );
});

test('user can mark notification as read', function () {
    $admin = dashboardAdmin();
    
    // Send a notification to admin
    $vehicle = Vehicle::factory()->create(['status' => 'available']);
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id]);
    $admin->notify(new \App\Notifications\NewBookingNotification($booking));

    $notification = $admin->unreadNotifications()->first();
    expect($notification)->not->toBeNull();

    $response = $this->actingAs($admin)->patch("/notifications/{$notification->id}/read");

    $response->assertRedirect();
    expect($admin->fresh()->unreadNotifications()->count())->toBe(0);
});

test('user can mark all notifications as read', function () {
    $admin = dashboardAdmin();
    
    $vehicle = Vehicle::factory()->create(['status' => 'available']);
    $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id]);
    
    // Trigger 2 notifications
    $admin->notify(new \App\Notifications\NewBookingNotification($booking));
    $admin->notify(new \App\Notifications\NewBookingNotification($booking));

    expect($admin->unreadNotifications()->count())->toBe(2);

    $response = $this->actingAs($admin)->post("/notifications/read-all");

    $response->assertRedirect();
    expect($admin->fresh()->unreadNotifications()->count())->toBe(0);
});
