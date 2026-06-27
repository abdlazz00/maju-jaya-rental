<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerService $customerService
    ) {}

    public function index(Request $request): Response
    {
        $filters   = $request->only(['search']);
        $customers = $this->customerService->list($filters, 15);

        return Inertia::render('customers/pages/CustomerList', [
            'customers' => $customers,
            'filters'   => $filters,
        ]);
    }

    public function show(int $id): Response
    {
        $customer = $this->customerService->find($id);

        // Load customer booking history
        $bookings = $customer->bookings()
            ->with('vehicle')
            ->latest()
            ->paginate(10);

        return Inertia::render('customers/pages/CustomerDetail', [
            'customer' => $customer,
            'bookings' => $bookings,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|max:150|unique:users,email',
            'phone'    => 'required|string|max:20',
            'nik'      => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'password' => 'nullable|string|min:8',
        ]);

        $this->customerService->create($data, auth()->id());

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.customers.index")
            ->with('success', 'Customer baru berhasil didaftarkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $customer = $this->customerService->find($id);

        $data = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|max:150|unique:users,email,' . $customer->id,
            'phone'    => 'required|string|max:20',
            'nik'      => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'password' => 'nullable|string|min:8',
        ]);

        $this->customerService->update($customer, $data, auth()->id());

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.customers.index")
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $customer = $this->customerService->find($id);
        $this->customerService->delete($customer, auth()->id());

        $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';
        return redirect()->route("{$prefix}.customers.index")
            ->with('success', 'Customer berhasil dihapus (soft delete).');
    }
}
