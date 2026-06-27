# Sprint 7 — Dashboard, Notifikasi & Real-time

**Goal:** Implement comprehensive dashboard statistics for Owner & Admin, database notifications with real-time broadcasting (via Laravel Reverb/Events), and email notifications.

---

## Task 1: Create Notifications Table Migration
Run `php artisan make:notifications-table` to create the standard Laravel notifications migration, then run `php artisan migrate`.

## Task 2: DashboardService & Controller
Create a `DashboardService` that calculates:
- Owner Stats (Total Revenue, Active Bookings, Running Vehicles, 12-Month Revenue Chart Data, Busiest Vehicles).
- Admin Stats (Today's Bookings, Running/Active Contracts, Available Vehicles, Overdue Contracts).

Create `DashboardController` and map `/owner/dashboard` and `/admin/dashboard` routes.

## Task 3: In-App & Email Notifications
Implement three notification classes:
1. `NewBookingNotification` (sent to admins/owners when a booking is created).
2. `UnitOverdueNotification` (sent when a rental contract passes agreed return date).
3. `ContractClosedNotification` (sent to customer/admin when contract is closed).

Enable `database`, `mail`, and `broadcast` channels. Broadcast notifications should broadcast on a private user channel `App.Models.User.{id}`.

## Task 4: UI Dashboards
Implement:
1. `OwnerDashboard.vue`: stats, monthly revenue chart (using a simple styled SVG/HTML bar representation or PrimeVue Chart if available), busy vehicles ranking table.
2. `AdminDashboard.vue`: stats, overdue alert box with action links, daily summary.
3. `NotificationBell.vue`: in-app bell counter, dropdown to list notifications, and real-time listening via Echo.

## Task 5: Feature Tests
Verify:
1. Dashboard data calculations are accurate.
2. Notifications are stored in the database.
3. Overdue check logic works.
