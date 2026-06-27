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
});

// ─── Helpers ─────────────────────────────────────────────────────────────────

function contractAdmin(): User
{
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('admin');
    return $admin;
}

function contractCustomer(): User
{
    $customer = User::factory()->create(['is_active' => true]);
    $customer->assignRole('customer');
    return $customer;
}

function createContract(array $overrides = []): RentalContract
{
    $vehicle = Vehicle::factory()->create(['status' => 'available']);
    $booking = Booking::factory()->create([
        'vehicle_id' => $vehicle->id,
        'start_date' => now()->toDateString(),
        'end_date'   => now()->addDays(3)->toDateString(),
    ]);

    return RentalContract::factory()->create(array_merge([
        'booking_id'         => $booking->id,
        'status'             => 'pending',
        'agreed_return_date' => $booking->end_date,
        'late_fee_per_day'   => 50000,
    ], $overrides));
}

// ─── Tests ───────────────────────────────────────────────────────────────────

test('admin can view contracts index page', function () {
    $admin = contractAdmin();
    createContract();

    $response = $this->actingAs($admin)->get('/admin/contracts');

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('contracts/pages/ContractList', false)
          ->has('contracts')
          ->has('filters')
    );
});

test('admin can view contract detail page with grouped documents', function () {
    $admin    = contractAdmin();
    $contract = createContract();

    // Create a mock document
    ContractDocument::create([
        'contract_id'   => $contract->id,
        'document_type' => 'guarantee_doc',
        'file_path'     => 'test.pdf',
        'file_name'     => 'test.pdf',
        'uploaded_by'   => $admin->id,
    ]);

    $response = $this->actingAs($admin)->get("/admin/contracts/{$contract->id}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($p) =>
        $p->component('contracts/pages/ContractDetail', false)
          ->has('contract')
          ->where('contract.id', $contract->id)
          ->has('documents.guarantee_docs')
          ->has('documents.pre_handover_photos')
          ->has('documents.post_return_photos')
    );
});

test('admin can sign contract (transition pending to confirmed)', function () {
    $admin    = contractAdmin();
    $contract = createContract(['status' => 'pending']);

    $response = $this->actingAs($admin)->patch("/admin/contracts/{$contract->id}/status", [
        'status' => 'confirmed',
    ]);

    $response->assertRedirect();
    expect($contract->fresh()->status)->toBe('confirmed');
    expect($contract->fresh()->signed_at)->not->toBeNull();
});

test('admin can return contract with denda calculation', function () {
    $admin    = contractAdmin();
    // Agreed return: today. Actual return: 2 days late.
    $contract = createContract([
        'status'             => 'confirmed',
        'agreed_return_date' => now()->toDateString(),
        'late_fee_per_day'   => 100000,
    ]);

    $actualReturn = now()->addDays(2)->toDateString();

    $response = $this->actingAs($admin)->patch("/admin/contracts/{$contract->id}/status", [
        'status'             => 'returned',
        'actual_return_date' => $actualReturn,
    ]);

    $response->assertRedirect();
    $fresh = $contract->fresh();
    expect($fresh->status)->toBe('returned');
    expect($fresh->actual_return_date->toDateString())->toBe($actualReturn);
    expect($fresh->late_days)->toBe(2);
    expect((float) $fresh->total_late_fee)->toBe(200000.0);
});

test('admin can close returned contract via final payment', function () {
    $admin    = contractAdmin();
    $contract = createContract([
        'status'             => 'returned',
        'actual_return_date' => now()->toDateString(),
        'dp_amount'          => 100000,
        'final_amount'       => 100000,
    ]);

    $response = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/payment/final", [
        'payment_method' => 'cash',
    ]);

    $response->assertRedirect();
    $fresh = $contract->fresh();
    expect($fresh->status)->toBe('closed');
    expect($fresh->closed_at)->not->toBeNull();
    expect($fresh->final_paid)->toBeTrue();
});

test('closing returned contract without payment is blocked', function () {
    $admin    = contractAdmin();
    $contract = createContract([
        'status'             => 'returned',
        'actual_return_date' => now()->toDateString(),
    ]);

    $response = $this->actingAs($admin)->patch("/admin/contracts/{$contract->id}/status", [
        'status' => 'closed',
    ]);

    $response->assertRedirect();
    expect(session('error'))->toContain('pelunasan');
    expect($contract->fresh()->status)->toBe('returned');
});

test('admin can upload guarantee document', function () {
    $admin    = contractAdmin();
    $contract = createContract();

    $file = UploadedFile::fake()->create('ktp.pdf', 500, 'application/pdf');

    $response = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/documents", [
        'file'          => $file,
        'document_type' => 'guarantee_doc',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('contract_documents', [
        'contract_id'   => $contract->id,
        'document_type' => 'guarantee_doc',
        'file_name'     => 'ktp.pdf',
    ]);
});

test('pre-handover photo upload enforces max 10 limit', function () {
    $admin    = contractAdmin();
    $contract = createContract();

    // Seed 10 pre-handover documents
    for ($i = 0; $i < 10; $i++) {
        ContractDocument::create([
            'contract_id'   => $contract->id,
            'document_type' => 'pre_handover_photo',
            'file_path'     => "pre_{$i}.jpg",
            'file_name'     => "pre_{$i}.jpg",
            'uploaded_by'   => $admin->id,
        ]);
    }

    $file = UploadedFile::fake()->create('pre_11.jpg', 500, 'image/jpeg');

    $response = $this->actingAs($admin)->post("/admin/contracts/{$contract->id}/documents", [
        'file'          => $file,
        'document_type' => 'pre_handover_photo',
    ]);

    $response->assertSessionHasErrors('file');
});

test('admin can delete a document', function () {
    $admin    = contractAdmin();
    $contract = createContract();

    $doc = ContractDocument::create([
        'contract_id'   => $contract->id,
        'document_type' => 'guarantee_doc',
        'file_path'     => 'documents/ktp.pdf',
        'file_name'     => 'ktp.pdf',
        'uploaded_by'   => $admin->id,
    ]);

    // Put a fake file in the disk to test deletion
    Storage::disk('public')->put('documents/ktp.pdf', 'dummy content');

    $response = $this->actingAs($admin)->delete("/admin/contracts/documents/{$doc->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('contract_documents', ['id' => $doc->id]);
    Storage::disk('public')->assertMissing('documents/ktp.pdf');
});

test('admin can download contract PDF', function () {
    $admin    = contractAdmin();
    $contract = createContract();

    $response = $this->actingAs($admin)->get("/admin/contracts/{$contract->id}/pdf");

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
});

test('customer cannot access contract management', function () {
    $customer = contractCustomer();
    $contract = createContract();

    $response = $this->actingAs($customer)->get('/admin/contracts');
    $response->assertStatus(403);

    $response2 = $this->actingAs($customer)->get("/admin/contracts/{$contract->id}");
    $response2->assertStatus(403);
});
