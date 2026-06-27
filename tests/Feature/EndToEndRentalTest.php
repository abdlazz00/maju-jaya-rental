<?php

use App\Models\Booking;
use App\Models\ContractDocument;
use App\Models\RentalContract;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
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

    // Seed default settings
    Setting::setValue('company_name', 'Maju Jaya Rental');
    Setting::setValue('late_fee_per_day', 100000);
});

test('comprehensive end-to-end rental and contract lifecycle', function () {
    // 1. Setup Roles & Staff
    $owner = User::factory()->create(['is_active' => true]);
    $owner->assignRole('owner');

    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('admin');

    // 2. Create Vehicle
    $vehicle = Vehicle::factory()->create([
        'brand'          => 'Toyota',
        'model'          => 'Avanza',
        'license_plate'  => 'D 1234 ABC',
        'price_per_day'  => 300000,
        'status'         => 'available',
    ]);

    // 3. Customer Registration
    $responseReg = $this->post('/register', [
        'name'                  => 'Rian P',
        'email'                 => 'rian@example.com',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
        'phone'                 => '081234567890',
        'nik'                   => '3273000000000001',
        'address'               => 'Jl. Kebon Jeruk No. 5',
    ]);
    $responseReg->assertRedirect('/customer/dashboard');

    $customer = User::where('email', 'rian@example.com')->first();
    expect($customer->hasRole('customer'))->toBeTrue();

    // 4. Customer books vehicle from Landing Page
    $startDate = now()->toDateString();
    $endDate   = now()->addDays(2)->toDateString(); // 3 days total: start, start+1, start+2

    $responseBooking = $this->actingAs($admin)->post('/admin/bookings', [
        'vehicle_id'       => $vehicle->id,
        'customer_name'    => $customer->name,
        'customer_phone'   => $customer->phone,
        'customer_email'   => $customer->email,
        'customer_nik'     => $customer->nik,
        'customer_address' => 'Jl. Merdeka No. 10',
        'start_date'       => $startDate,
        'end_date'         => $endDate,
        'mode'             => 'customer',
        'user_id'          => $customer->id,
    ]);

    // Redirect to detail booking page
    $booking = Booking::first();
    $responseBooking->assertRedirect("/admin/bookings/{$booking->id}");
    
    expect($booking->status)->toBe('confirmed');
    expect($booking->total_days)->toBe(3);
    expect((float) $booking->total_price)->toBe(900000.0);

    // Verify Contract was auto-created
    $contract = RentalContract::where('booking_id', $booking->id)->first();
    expect($contract)->not->toBeNull();
    expect($contract->status)->toBe('pending');
    expect((float) $contract->late_fee_per_day)->toBe(100000.0);

    // 5. Admin signs/confirms the contract (transits pending to confirmed)
    $responseConfirm = $this->actingAs($admin)->patch("/admin/contracts/{$contract->id}/status", [
        'status' => 'confirmed',
    ]);
    $responseConfirm->assertRedirect();
    expect($contract->fresh()->status)->toBe('confirmed');

    // 6. Admin uploads guarantee document
    $guaranteeFile = UploadedFile::fake()->create('ktp.pdf', 300, 'application/pdf');
    $responseUpload = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/documents", [
        'file'          => $guaranteeFile,
        'document_type' => 'guarantee_doc',
    ]);
    $responseUpload->assertRedirect();
    $this->assertDatabaseHas('contract_documents', [
        'contract_id'   => $contract->id,
        'document_type' => 'guarantee_doc',
        'file_name'     => 'ktp.pdf',
    ]);

    // 7. Admin uploads pre-handover photo
    $prePhoto = UploadedFile::fake()->create('pre1.jpg', 500, 'image/jpeg');
    $responsePrePhoto = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/documents", [
        'file'          => $prePhoto,
        'document_type' => 'pre_handover_photo',
    ]);
    $responsePrePhoto->assertRedirect();
    $this->assertDatabaseHas('contract_documents', [
        'contract_id'   => $contract->id,
        'document_type' => 'pre_handover_photo',
    ]);

    // 8. Vehicle is returned LATE (e.g. 2 days late)
    // Agreed return: endDate. Actual return: endDate + 2 days
    $actualReturnDate = now()->addDays(4)->toDateString();
    $responseReturn = $this->actingAs($admin)->patch("/admin/contracts/{$contract->id}/status", [
        'status'             => 'returned',
        'actual_return_date' => $actualReturnDate,
    ]);
    $responseReturn->assertRedirect();

    $freshContract = $contract->fresh();
    expect($freshContract->status)->toBe('returned');
    expect($freshContract->late_days)->toBe(2);
    expect((float) $freshContract->total_late_fee)->toBe(200000.0);

    // 9. Admin uploads post-return photo
    $postPhoto = UploadedFile::fake()->create('post1.jpg', 500, 'image/jpeg');
    $responsePostPhoto = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/documents", [
        'file'          => $postPhoto,
        'document_type' => 'post_return_photo',
    ]);
    $responsePostPhoto->assertRedirect();
    $this->assertDatabaseHas('contract_documents', [
        'contract_id'   => $contract->id,
        'document_type' => 'post_return_photo',
    ]);

    // 10. Admin records final payment — this closes the contract automatically
    $responseClose = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/payment/final", [
        'payment_method' => 'cash',
    ]);
    $responseClose->assertRedirect();
    $freshClosed = $contract->fresh();
    expect($freshClosed->status)->toBe('closed');
    expect($freshClosed->final_paid)->toBeTrue();

    // 11. Owner checks dashboard to verify total revenue updates with the late denda fee
    // Total Revenue should be booking total price (900000) + late fee (200000) = 1100000
    $responseDashboard = $this->actingAs($owner)->get('/owner/dashboard');
    $responseDashboard->assertStatus(200);
    $responseDashboard->assertInertia(fn ($p) =>
        $p->where('stats.total_revenue', 1100000)
    );
});
