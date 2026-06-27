<?php

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'owner']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'customer']);
    Storage::fake('public');
});

// ─── Helpers ─────────────────────────────────────────────────────────────────

function ssOwner(): User
{
    $owner = User::factory()->create(['is_active' => true]);
    $owner->assignRole('owner');
    return $owner;
}

function ssAdmin(): User
{
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('admin');
    return $admin;
}

function ssCustomer(): User
{
    $customer = User::factory()->create(['is_active' => true]);
    $customer->assignRole('customer');
    return $customer;
}

// ─── Staff Management Tests ──────────────────────────────────────────────────

test('owner can view staff list', function () {
    $owner = ssOwner();
    $response = $this->actingAs($owner)->get('/owner/staff');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('staff/pages/StaffList', false)->has('staff')
    );
});

test('owner can create a staff member which assigns admin role and logs activity', function () {
    $owner = ssOwner();

    $response = $this->actingAs($owner)->post('/owner/staff', [
        'name'     => 'Staff Baru',
        'email'    => 'newstaff@example.com',
        'password' => 'password123',
        'phone'    => '0812345678',
        'address'  => 'Bandung',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('users', ['email' => 'newstaff@example.com']);
    
    $staff = User::where('email', 'newstaff@example.com')->first();
    expect($staff->hasRole('admin'))->toBeTrue();

    // Check activity logs
    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $owner->id,
        'action'  => 'create_staff',
    ]);
});

test('owner can toggle staff active status but cannot deactivate themselves', function () {
    $owner = ssOwner();
    $staff = ssAdmin();

    // 1. Toggle active status of a staff member
    $response = $this->actingAs($owner)->patch("/owner/staff/{$staff->id}/toggle-status");
    $response->assertRedirect();
    expect($staff->fresh()->is_active)->toBeFalse();

    // 2. Try to deactivate themselves
    $response2 = $this->actingAs($owner)->patch("/owner/staff/{$owner->id}/toggle-status");
    $response2->assertSessionHasErrors('status');
});

test('owner can view staff activity log page', function () {
    $owner = ssOwner();
    $staff = ssAdmin();

    // Log an activity for staff
    ActivityLog::create([
        'user_id' => $staff->id,
        'action'  => 'test_action',
    ]);

    $response = $this->actingAs($owner)->get("/owner/staff/{$staff->id}/logs");

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('staff/pages/StaffActivityLog', false)
          ->where('staff.id', $staff->id)
          ->has('logs.data')
    );
});

// ─── Settings Tests ──────────────────────────────────────────────────────────

test('owner can view and update system settings', function () {
    $owner = ssOwner();

    // 1. View settings
    $response = $this->actingAs($owner)->get('/owner/settings');
    $response->assertStatus(200);

    // 2. Update settings
    $logoFile = UploadedFile::fake()->create('logo.png', 200, 'image/png');

    $response2 = $this->actingAs($owner)->post('/owner/settings', [
        'company_name'     => 'Maju Jaya Baru',
        'company_address'  => 'Bandung Barat',
        'company_phone'    => '082222222',
        'late_fee_per_day' => 75000,
        'dp_percentage'    => 50,
        'company_logo'     => $logoFile,
    ]);

    $response2->assertRedirect();
    expect(Setting::getValue('company_name'))->toBe('Maju Jaya Baru');
    expect(Setting::getValue('late_fee_per_day'))->toBe('75000');
    expect(Setting::getValue('company_logo'))->not->toBeNull();

    // Verify activity logged
    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $owner->id,
        'action'  => 'update_settings',
    ]);
});

// ─── Customer CRUD Tests ─────────────────────────────────────────────────────

test('admin can manage customer CRUD', function () {
    $admin = ssAdmin();

    // 1. Index
    $response = $this->actingAs($admin)->get('/admin/customers');
    $response->assertStatus(200);

    // 2. Store customer
    $responseStore = $this->actingAs($admin)->post('/admin/customers', [
        'name'  => 'Customer Test',
        'email' => 'customertest@example.com',
        'phone' => '087777777',
        'nik'   => '32731111111',
    ]);
    $responseStore->assertRedirect();
    $this->assertDatabaseHas('users', ['email' => 'customertest@example.com']);
    $customer = User::where('email', 'customertest@example.com')->first();
    expect($customer->hasRole('customer'))->toBeTrue();

    // 3. Detail
    $responseShow = $this->actingAs($admin)->get("/admin/customers/{$customer->id}");
    $responseShow->assertStatus(200);

    // 4. Update
    $responseUpdate = $this->actingAs($admin)->put("/admin/customers/{$customer->id}", [
        'name'  => 'Customer Updated',
        'email' => 'customertest@example.com',
        'phone' => '087777777',
        'nik'   => '32731111111',
    ]);
    $responseUpdate->assertRedirect();
    expect($customer->fresh()->name)->toBe('Customer Updated');

    // 5. Destroy (Soft Delete)
    $responseDestroy = $this->actingAs($admin)->delete("/admin/customers/{$customer->id}");
    $responseDestroy->assertRedirect();
    expect($customer->fresh()->deleted_at)->not->toBeNull();
});

// ─── Authorization Tests ─────────────────────────────────────────────────────

test('admin cannot manage staff or settings', function () {
    $admin = ssAdmin();
    $staff = ssOwner();

    $this->actingAs($admin)->get('/owner/staff')->assertStatus(403);
    $this->actingAs($admin)->get("/owner/staff/{$staff->id}/logs")->assertStatus(403);
    $this->actingAs($admin)->get('/owner/settings')->assertStatus(403);
});

test('customer cannot manage staff, settings, or customers', function () {
    $customer = ssCustomer();
    $staff    = ssOwner();

    $this->actingAs($customer)->get('/owner/staff')->assertStatus(403);
    $this->actingAs($customer)->get('/owner/settings')->assertStatus(403);
    $this->actingAs($customer)->get('/admin/customers')->assertStatus(403);
});
