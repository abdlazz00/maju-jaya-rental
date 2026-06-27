<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\Contract\ContractController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Vehicle\VehicleController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public contract share link (no auth required)
Route::get('kontrak/{shareToken}', [ContractController::class, 'publicView'])->name('contract.public');

// Public vehicle availability check (no auth required)
Route::get('vehicles/check-available', [VehicleController::class, 'available'])->name('vehicles.check-available');

// Guest booking — no login required
Route::get('book', [BookingController::class, 'guestForm'])->name('booking.guest');
Route::post('book', [BookingController::class, 'storeGuest'])->name('booking.guest.store');
Route::get('book/berhasil/{bookingNumber}', [BookingController::class, 'guestSuccess'])->name('booking.guest.success');

Route::get('/', function () {
    $vehicles = \App\Models\Vehicle::with('photos')
        ->where('status', 'available')
        ->latest()
        ->take(9)
        ->get();
    return Inertia::render('landing/pages/Home', [
        'canLogin'    => Route::has('login'),
        'canRegister' => Route::has('register'),
        'vehicles'    => $vehicles,
        'siteStats'   => [
            'total_vehicles'  => \App\Models\Vehicle::count(),
            'total_customers' => \App\Models\User::whereHas('roles', fn ($q) => $q->where('name', 'customer'))->count(),
            'total_completed' => \App\Models\Booking::where('status', 'completed')->count(),
        ],
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('dashboard', function () {
        $user = auth()->user();
        if ($user->hasRole('owner')) {
            return redirect()->route('owner.dashboard');
        } elseif ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    })->name('dashboard');
});

// Temporary route structure for testing dashboards and role authorization
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'ownerDashboard'])->name('dashboard');
    
    // Staff & Settings Management (Owner-only)
    Route::resource('staff', StaffController::class)->except(['destroy']);
    Route::patch('staff/{id}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggle-status');
    Route::get('staff/{id}/logs', [StaffController::class, 'activityLogs'])->name('staff.logs');
    
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    // Operations for Owner
    Route::get('vehicles/available', [VehicleController::class, 'available'])->name('vehicles.available');
    Route::resource('vehicles', VehicleController::class);
    Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.update-status');
    Route::delete('vehicles/photos/{photo}', [VehicleController::class, 'destroyPhoto'])->name('vehicles.photos.destroy');

    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');

    Route::get('contracts', [ContractController::class, 'index'])->name('contracts.index');
    Route::get('contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');
    Route::patch('contracts/{contract}/status', [ContractController::class, 'updateStatus'])->name('contracts.update-status');
    Route::post('contracts/{contract}/documents', [ContractController::class, 'uploadDocument'])->name('contracts.documents.upload');
    Route::delete('contracts/documents/{document}', [ContractController::class, 'destroyDocument'])->name('contracts.documents.destroy');
    Route::get('contracts/{contract}/pdf', [ContractController::class, 'exportPdf'])->name('contracts.pdf');
    Route::post('contracts/{contract}/payment/dp', [ContractController::class, 'recordDpPayment'])->name('contracts.payment.dp');
    Route::post('contracts/{contract}/payment/final', [ContractController::class, 'recordFinalPayment'])->name('contracts.payment.final');
    Route::get('contracts/{contract}/receipt/dp', [ContractController::class, 'receiptDp'])->name('contracts.receipt.dp');
    Route::get('contracts/{contract}/receipt/final', [ContractController::class, 'receiptFinal'])->name('contracts.receipt.final');

    Route::resource('customers', CustomerController::class)->except(['create', 'edit']);
});

// Notifications routes
Route::middleware('auth')->group(function () {
    Route::patch('notifications/{id}/read', [DashboardController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [DashboardController::class, 'markAllAsRead'])->name('notifications.read-all');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('dashboard', function () {
        $user     = auth()->user();
        $bookings = \App\Models\Booking::with('vehicle')
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();
        return Inertia::render('dashboard/pages/CustomerDashboard', [
            'bookings' => $bookings,
        ]);
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Operations for Admin
    Route::get('vehicles/available', [VehicleController::class, 'available'])->name('vehicles.available');
    Route::resource('vehicles', VehicleController::class);
    Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.update-status');
    Route::delete('vehicles/photos/{photo}', [VehicleController::class, 'destroyPhoto'])->name('vehicles.photos.destroy');

    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');

    Route::get('contracts', [ContractController::class, 'index'])->name('contracts.index');
    Route::get('contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');
    Route::patch('contracts/{contract}/status', [ContractController::class, 'updateStatus'])->name('contracts.update-status');
    Route::post('contracts/{contract}/documents', [ContractController::class, 'uploadDocument'])->name('contracts.documents.upload');
    Route::delete('contracts/documents/{document}', [ContractController::class, 'destroyDocument'])->name('contracts.documents.destroy');
    Route::get('contracts/{contract}/pdf', [ContractController::class, 'exportPdf'])->name('contracts.pdf');
    Route::post('contracts/{contract}/payment/dp', [ContractController::class, 'recordDpPayment'])->name('contracts.payment.dp');
    Route::post('contracts/{contract}/payment/final', [ContractController::class, 'recordFinalPayment'])->name('contracts.payment.final');
    Route::get('contracts/{contract}/receipt/dp', [ContractController::class, 'receiptDp'])->name('contracts.receipt.dp');
    Route::get('contracts/{contract}/receipt/final', [ContractController::class, 'receiptFinal'])->name('contracts.receipt.final');

    Route::resource('customers', CustomerController::class)->except(['create', 'edit']);
});
