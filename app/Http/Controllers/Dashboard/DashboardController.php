<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    /**
     * Render the Owner Dashboard page.
     */
    public function ownerDashboard(Request $request): Response
    {
        $stats = $this->dashboardService->getOwnerStats();

        return Inertia::render('dashboard/pages/OwnerDashboard', [
            'stats' => $stats,
        ]);
    }

    /**
     * Render the Admin Dashboard page.
     */
    public function adminDashboard(Request $request): Response
    {
        $stats = $this->dashboardService->getAdminStats();

        return Inertia::render('dashboard/pages/AdminDashboard', [
            'stats' => $stats,
        ]);
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai dibaca.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }
}
