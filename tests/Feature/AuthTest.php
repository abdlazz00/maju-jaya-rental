<?php

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'owner']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'customer']);
});

test('registration page can be rendered', function () {
    $response = $this->get('/register');
    $response->assertStatus(200);
});

test('customer can register and is assigned customer role', function () {
    $response = $this->post('/register', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'phone' => '081234567899',
        'address' => 'Jl. Merdeka No. 12, Bandung',
        'nik' => '3273012345678901',
    ]);

    $response->assertRedirect('/customer/dashboard');
    $this->assertDatabaseHas('users', ['email' => 'budi@example.com']);
    
    $user = User::where('email', 'budi@example.com')->first();
    expect($user->hasRole('customer'))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

test('login page can be rendered', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
});

test('owner user can authenticate and is redirected to owner dashboard', function () {
    $owner = User::create([
        'name' => 'Pak Owner',
        'email' => 'owner@example.com',
        'password' => Hash::make('password123'),
        'phone' => '08123456789',
        'address' => 'Owner Address',
        'nik' => '1111111111111111',
        'is_active' => true,
    ]);
    $owner->assignRole('owner');

    $response = $this->post('/login', [
        'email' => 'owner@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/owner/dashboard');
    $this->assertAuthenticatedAs($owner);
});

test('admin user can authenticate and is redirected to admin dashboard', function () {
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

    $response = $this->post('/login', [
        'email' => 'admin@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($admin);
});

test('customer user can authenticate and is redirected to customer dashboard', function () {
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

    $response = $this->post('/login', [
        'email' => 'customer@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/customer/dashboard');
    $this->assertAuthenticatedAs($customer);
});

test('users can not authenticate with invalid password', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('password123'),
        'phone' => '08123456789',
        'address' => 'Test Address',
        'nik' => '1234567890123456',
        'is_active' => true,
    ]);

    $response = $this->post('/login', [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});

test('user can logout', function () {
    $user = User::create([
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'password' => Hash::make('password123'),
        'phone' => '08123456789',
        'address' => 'Test Address',
        'nik' => '1234567890123456',
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $response = $this->post('/logout');

    $response->assertRedirect('/');
    $this->assertGuest();
});

test('unauthorized role cannot access role-restricted dashboard', function () {
    $customer = User::create([
        'name' => 'Customer Biasa',
        'email' => 'customer@example.com',
        'password' => Hash::make('password123'),
        'phone' => '08123456789',
        'address' => 'Customer Address',
        'nik' => '3333333333333333',
        'is_active' => true,
    ]);
    $customer->assignRole('customer');

    $this->actingAs($customer);

    $response = $this->get('/owner/dashboard');

    $response->assertStatus(403);
});

test('deactivated user cannot authenticate', function () {
    $deactivated = User::create([
        'name' => 'Deactivated User',
        'email' => 'inactive@example.com',
        'password' => Hash::make('password123'),
        'phone' => '08123456789',
        'address' => 'Inactive Address',
        'nik' => '9999999999999999',
        'is_active' => false,
    ]);
    $deactivated->assignRole('customer');

    $response = $this->post('/login', [
        'email' => 'inactive@example.com',
        'password' => 'password123',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});
