<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\StaffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StaffController extends Controller
{
    public function __construct(
        protected StaffService       $staffService,
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): Response
    {
        $filters = $request->only(['status', 'search']);
        $staff   = $this->staffService->list($filters, 15);

        return Inertia::render('staff/pages/StaffList', [
            'staff'   => $staff,
            'filters' => $filters,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('staff/pages/StaffForm', [
            'staff' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
        ]);

        $this->staffService->create($data, auth()->id());

        return redirect()->route('owner.staff.index')
            ->with('success', 'Staff baru berhasil ditambahkan.');
    }

    public function edit(int $id): Response
    {
        $staff = $this->staffService->find($id);

        return Inertia::render('staff/pages/StaffForm', [
            'staff' => $staff,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $staff = $this->staffService->find($id);

        $data = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|max:150|unique:users,email,' . $staff->id,
            'password' => 'nullable|string|min:8',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
        ]);

        $this->staffService->update($staff, $data, auth()->id());

        return redirect()->route('owner.staff.index')
            ->with('success', 'Data staff berhasil diperbarui.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $staff = $this->staffService->find($id);
        $this->staffService->toggleStatus($staff, auth()->id());

        return back()->with('success', 'Status keaktifan staff berhasil diubah.');
    }

    public function activityLogs(int $id): Response
    {
        $staff = $this->staffService->find($id);
        $logs  = $this->activityLogService->getLogsByUser($staff->id, 15);

        return Inertia::render('staff/pages/StaffActivityLog', [
            'staff' => $staff,
            'logs'  => $logs,
        ]);
    }
}
