<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_owner_can_access_owner_dashboard(): void
    {
        $owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@example.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'address' => 'Owner Address',
            'nik' => '1111111111111111',
            'is_active' => true,
        ]);
        $owner->assignRole('owner');

        $response = $this->actingAs($owner)->get('/owner/dashboard');

        $response->assertStatus(200);
    }

    public function test_non_owner_cannot_access_owner_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'address' => 'Customer Address',
            'nik' => '3333333333333333',
            'is_active' => true,
        ]);
        $customer->assignRole('customer');

        $response = $this->actingAs($customer)->get('/owner/dashboard');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'address' => 'Admin Address',
            'nik' => '2222222222222222',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'address' => 'Customer Address',
            'nik' => '3333333333333333',
            'is_active' => true,
        ]);
        $customer->assignRole('customer');

        $response = $this->actingAs($customer)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_customer_can_access_customer_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'address' => 'Customer Address',
            'nik' => '3333333333333333',
            'is_active' => true,
        ]);
        $customer->assignRole('customer');

        $response = $this->actingAs($customer)->get('/customer/dashboard');

        $response->assertStatus(200);
    }

    public function test_non_customer_cannot_access_customer_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'address' => 'Admin Address',
            'nik' => '2222222222222222',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/customer/dashboard');

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_any_dashboard(): void
    {
        $response = $this->get('/owner/dashboard');
        $response->assertRedirect('/login');

        $response2 = $this->get('/admin/dashboard');
        $response2->assertRedirect('/login');

        $response3 = $this->get('/customer/dashboard');
        $response3->assertRedirect('/login');
    }
}
