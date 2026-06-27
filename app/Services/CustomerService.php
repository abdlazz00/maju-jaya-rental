<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class CustomerService
{
    public function __construct(
        protected ActivityLogService $logger
    ) {}

    /**
     * List all customers.
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return User::role('customer')
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('name', 'ilike', "%{$search}%")
                       ->orWhere('email', 'ilike', "%{$search}%")
                       ->orWhere('phone', 'ilike', "%{$search}%")
                       ->orWhere('nik', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a customer by ID.
     */
    public function find(int $id): User
    {
        return User::role('customer')->findOrFail($id);
    }

    /**
     * Create a new customer.
     */
    public function create(array $data, int $creatorId): User
    {
        $customer = User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password'] ?? '12345678'), // default password if not provided
            'phone'      => $data['phone'] ?? null,
            'nik'        => $data['nik'] ?? null,
            'address'    => $data['address'] ?? null,
            'is_active'  => true,
            'joined_at'  => now(),
        ]);

        $customer->assignRole('customer');

        $this->logger->log(
            $creatorId, 
            'create_customer', 
            "Membuat customer baru: {$customer->name} ({$customer->email})"
        );

        return $customer;
    }

    /**
     * Update customer details.
     */
    public function update(User $customer, array $data, int $editorId): User
    {
        $updateData = [
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'] ?? null,
            'nik'     => $data['nik'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $customer->update($updateData);

        $this->logger->log(
            $editorId, 
            'update_customer', 
            "Memperbarui data customer: {$customer->name}"
        );

        return $customer->fresh();
    }

    /**
     * Soft delete a customer.
     */
    public function delete(User $customer, int $editorId): void
    {
        $customerName = $customer->name;
        $customer->delete();

        $this->logger->log(
            $editorId, 
            'delete_customer', 
            "Menghapus customer (soft delete): {$customerName}"
        );
    }
}
