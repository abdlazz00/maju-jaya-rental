<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ContractDocument;
use App\Models\RentalContract;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_model_and_relationships(): void
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'phone' => '08123456789',
            'address' => 'Test Address',
            'nik' => '1234567890123456',
            'birth_date' => '1990-01-01',
            'gender' => 'male',
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2022,
            'license_plate' => 'B 1234 CD',
            'color' => 'Black',
            'transmission' => 'automatic',
            'seat_capacity' => 7,
            'fuel_type' => 'gasoline',
            'price_per_day' => 350000.00,
            'status' => 'available',
        ]);

        $booking = Booking::create([
            'booking_number' => 'BK-0001',
            'vehicle_id' => $vehicle->id,
            'user_id' => $user->id,
            'customer_name' => 'John Doe',
            'customer_phone' => '08123456789',
            'customer_email' => 'john@example.com',
            'start_date' => '2026-07-01',
            'end_date' => '2026-07-03',
            'total_days' => 2,
            'price_per_day' => 350000.00,
            'total_price' => 700000.00,
            'status' => 'pending',
            'admin_id' => $admin->id,
        ]);

        $contract = RentalContract::create([
            'contract_number' => 'CTR-0001',
            'booking_id' => $booking->id,
            'status' => 'active',
            'agreed_return_date' => '2026-07-03',
            'late_fee_per_day' => 50000.00,
        ]);

        $document = ContractDocument::create([
            'contract_id' => $contract->id,
            'document_type' => 'ktp',
            'file_path' => 'documents/ktp.pdf',
            'file_name' => 'ktp.pdf',
            'uploaded_by' => $user->id,
        ]);

        // Assert relationships from User side
        $this->assertCount(1, $user->bookings);
        $this->assertEquals('BK-0001', $user->bookings->first()->booking_number);

        $this->assertCount(1, $admin->managedBookings);
        $this->assertEquals('BK-0001', $admin->managedBookings->first()->booking_number);

        $this->assertCount(1, $user->uploadedDocuments);
        $this->assertEquals('ktp.pdf', $user->uploadedDocuments->first()->file_name);
    }

    public function test_vehicle_and_vehicle_photos(): void
    {
        $vehicle = Vehicle::create([
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2022,
            'license_plate' => 'B 1234 CD',
            'color' => 'Black',
            'transmission' => 'automatic',
            'seat_capacity' => 7,
            'fuel_type' => 'gasoline',
            'price_per_day' => 350000.00,
            'status' => 'available',
        ]);

        $photo1 = VehiclePhoto::create([
            'vehicle_id' => $vehicle->id,
            'photo_path' => 'photos/avanza1.jpg',
            'order' => 2,
        ]);

        $photo2 = VehiclePhoto::create([
            'vehicle_id' => $vehicle->id,
            'photo_path' => 'photos/avanza2.jpg',
            'order' => 1,
        ]);

        // Test ordered photos relationship
        $photos = $vehicle->photos;
        $this->assertCount(2, $photos);
        $this->assertEquals($photo2->id, $photos->first()->id); // order 1 should be first
        $this->assertEquals($photo1->id, $photos->last()->id);  // order 2 should be last

        $this->assertEquals($vehicle->id, $photo1->vehicle->id);
    }

    public function test_booking_relationships(): void
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $vehicle = Vehicle::create([
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2022,
            'license_plate' => 'B 1234 CD',
            'color' => 'Black',
            'transmission' => 'automatic',
            'seat_capacity' => 7,
            'fuel_type' => 'gasoline',
            'price_per_day' => 350000.00,
            'status' => 'available',
        ]);

        $booking = Booking::create([
            'booking_number' => 'BK-0001',
            'vehicle_id' => $vehicle->id,
            'user_id' => $user->id,
            'customer_name' => 'John Doe',
            'customer_phone' => '08123456789',
            'customer_email' => 'john@example.com',
            'start_date' => '2026-07-01',
            'end_date' => '2026-07-03',
            'total_days' => 2,
            'price_per_day' => 350000.00,
            'total_price' => 700000.00,
            'status' => 'pending',
            'admin_id' => $admin->id,
        ]);

        $contract = RentalContract::create([
            'contract_number' => 'CTR-0001',
            'booking_id' => $booking->id,
            'status' => 'active',
            'agreed_return_date' => '2026-07-03',
            'late_fee_per_day' => 50000.00,
        ]);

        $this->assertEquals($vehicle->id, $booking->vehicle->id);
        $this->assertEquals($user->id, $booking->user->id);
        $this->assertEquals($admin->id, $booking->admin->id);
        $this->assertEquals($contract->id, $booking->contract->id);
    }

    public function test_rental_contract_and_document_relationships(): void
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        $vehicle = Vehicle::create([
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2022,
            'license_plate' => 'B 1234 CD',
            'color' => 'Black',
            'transmission' => 'automatic',
            'seat_capacity' => 7,
            'fuel_type' => 'gasoline',
            'price_per_day' => 350000.00,
            'status' => 'available',
        ]);

        $booking = Booking::create([
            'booking_number' => 'BK-0001',
            'vehicle_id' => $vehicle->id,
            'customer_name' => 'John Doe',
            'customer_phone' => '08123456789',
            'customer_email' => 'john@example.com',
            'start_date' => '2026-07-01',
            'end_date' => '2026-07-03',
            'total_days' => 2,
            'price_per_day' => 350000.00,
            'total_price' => 700000.00,
            'status' => 'pending',
        ]);

        $contract = RentalContract::create([
            'contract_number' => 'CTR-0001',
            'booking_id' => $booking->id,
            'status' => 'active',
            'agreed_return_date' => '2026-07-03',
            'late_fee_per_day' => 50000.00,
        ]);

        $document = ContractDocument::create([
            'contract_id' => $contract->id,
            'document_type' => 'ktp',
            'file_path' => 'documents/ktp.pdf',
            'file_name' => 'ktp.pdf',
            'uploaded_by' => $user->id,
        ]);

        $this->assertEquals($booking->id, $contract->booking->id);
        $this->assertCount(1, $contract->documents);
        $this->assertEquals($document->id, $contract->documents->first()->id);
        $this->assertEquals($contract->id, $document->contract->id);
    }

    public function test_setting_model_helpers(): void
    {
        // Default value
        $this->assertEquals('default_val', Setting::getValue('non_existent', 'default_val'));

        // Set and Get value
        Setting::setValue('app_name', 'Maju Jaya Rental Custom');
        $this->assertEquals('Maju Jaya Rental Custom', Setting::getValue('app_name'));

        // Update value
        Setting::setValue('app_name', 'Maju Jaya Rental New');
        $this->assertEquals('Maju Jaya Rental New', Setting::getValue('app_name'));
    }
}
