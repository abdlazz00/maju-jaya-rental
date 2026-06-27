<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StaffService
{
    public function __construct(
        protected ActivityLogService $logger
    ) {}

    /**
     * List all staff members (users with role owner or admin).
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return User::role(['admin', 'owner'])
            ->with('roles')
            ->when($filters['status'] ?? null, function ($q, $status) {
                if ($status === 'active') {
                    $q->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('name', 'ilike', "%{$search}%")
                       ->orWhere('email', 'ilike', "%{$search}%")
                       ->orWhere('phone', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a staff member by ID.
     */
    public function find(int $id): User
    {
        return User::role(['admin', 'owner'])->findOrFail($id);
    }

    /**
     * Create a new staff member (default role: admin).
     */
    public function create(array $data, int $creatorId): User
    {
        $staff = User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'phone'      => $data['phone'] ?? null,
            'address'    => $data['address'] ?? null,
            'is_active'  => true,
            'joined_at'  => now(),
        ]);

        $staff->assignRole('admin');

        $this->logger->log(
            $creatorId, 
            'create_staff', 
            "Membuat staff baru: {$staff->name} ({$staff->email})"
        );

        return $staff;
    }

    /**
     * Update staff member details.
     */
    public function update(User $staff, array $data, int $editorId): User
    {
        $updateData = [
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $staff->update($updateData);

        $this->logger->log(
            $editorId, 
            'update_staff', 
            "Memperbarui data staff: {$staff->name}"
        );

        return $staff->fresh();
    }

    /**
     * Toggle the active status of a staff member.
     */
    public function toggleStatus(User $staff, int $editorId): User
    {
        // Owner cannot deactivate themselves
        if ($staff->id === $editorId) {
            throw ValidationException::withMessages([
                'status' => 'Anda tidak bisa menonaktifkan akun Anda sendiri.',
            ]);
        }

        $staff->is_active = !$staff->is_active;
        $staff->save();

        $statusStr = $staff->is_active ? 'mengaktifkan' : 'menonaktifkan';

        $this->logger->log(
            $editorId, 
            'toggle_staff_status', 
            "Berhasil {$statusStr} staff: {$staff->name}"
        );

        return $staff;
    }
}
