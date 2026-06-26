# Sprint 5 — Booking Flow (Frontend) & Landing Page

> **For Antigravity:** Execute in single-flow mode per `.agent/skills/single-flow-task-execution/SKILL.md`.

**Goal:** Build landing page (public), full booking flow (login/guest/walk-in), admin BookingList + BookingDetail + BookingForm pages, and customer portal (booking history). No emoticons anywhere. All icons are SVG.

**Tech:** Vue 3, Inertia.js, Laravel 12, Pest PHP, Neo Brutalism CSS design system.

**Page resolver:** `./features/{name}.vue` — so component `bookings/pages/BookingList` maps to `resources/js/features/bookings/pages/BookingList.vue`.

**Route context (already registered in web.php):**
- `GET /admin/bookings` → BookingController@index → `bookings/pages/BookingList`
- `GET /admin/bookings/create` → BookingController@create → `bookings/pages/BookingForm`
- `GET /admin/bookings/{booking}` → BookingController@show → `bookings/pages/BookingDetail`
- `PATCH /admin/bookings/{booking}/status` → BookingController@updateStatus

**User requirements:** No emoticons anywhere. All icons = inline SVG. Sidebar collapsible already done in Sprint 4.

---

## Pre-flight

Run: `php artisan test --no-coverage`
Expected: 49 tests passing.

---

## Task 1: GuestLayout.vue — Landing Page Layout

**File:** `resources/js/shared/layouts/GuestLayout.vue`

Public-facing layout with sticky navbar and footer. Neo Brutalism style.
Navbar: Logo left, nav links center, Login/Daftar buttons right.
Footer: Company info, quick links.

### Steps:
1. Create `resources/js/shared/layouts/GuestLayout.vue`
2. No emoticons; use SVG icons for navigation toggle (mobile hamburger)
3. Commit: `git commit -m "feat(sprint5): GuestLayout.vue - public navbar + footer"`

---

## Task 2: VehicleCard.vue — Card for Landing Page

**File:** `resources/js/features/landing/components/VehicleCard.vue`

Card shows: vehicle photo (or placeholder), brand/model, year, transmission, seat count, fuel type, price/day, status badge, "Pesan Sekarang" button.
- Status badge only shows for available vehicles
- Uses Neo Brutalism `.nb-card`, `.nb-badge`, `.nb-btn` classes
- SVG icons for seat, transmission, fuel, calendar
- No emoticons

### Steps:
1. Create `resources/js/features/landing/components/VehicleCard.vue`
2. Commit: `git commit -m "feat(sprint5): VehicleCard.vue - vehicle card for landing page"`

---

## Task 3: Home.vue — Hero + Vehicle Catalog

**File:** `resources/js/features/landing/pages/Home.vue` (overwrite existing placeholder)

Sections:
1. **Hero**: Dark background, large headline "Sewa Mobil Mudah & Terpercaya", subtitle, CTA buttons (Lihat Armada + Login)
2. **Fitur Unggulan**: 3 feature cards (Harga Transparan, Kontrak Digital, Armada Terawat) with SVG icons
3. **Armada Tersedia**: Grid of VehicleCard components for available vehicles
4. **Simulasi Harga**: Inline price calculator (date range input → total price estimate)
5. **Cara Sewa**: Step-by-step booking guide

Backend needs to pass available vehicles. Update `routes/web.php` home route to pass vehicles.

### Backend update (routes/web.php):
```php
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
    ]);
})->name('home');
```

### Steps:
1. Update home route to pass vehicles
2. Overwrite `resources/js/features/landing/pages/Home.vue`
3. Commit: `git commit -m "feat(sprint5): Home.vue - hero, features, vehicle catalog, price simulator"`

---

## Task 4: BookingForm.vue — Guest/Customer/Walk-in Booking Form

**File:** `resources/js/features/bookings/pages/BookingForm.vue`

Unified form supporting 3 modes controlled by `mode` prop:
- **walkin** (admin): Vehicle selector (dropdown of available vehicles), customer data fields, date picker, notes. POST to `/admin/bookings`
- **customer** (from landing): Pre-filled vehicle, customer data, date picker. Requires login.
- **guest** (from landing): Same as customer but with extra guest data fields (NIK, address)

The form uses `useForm` from Inertia. No emoticons. SVG icons for form section headers.

Admin walk-in form also has a vehicle search/select with price preview that updates when dates change.

### Steps:
1. Create `resources/js/features/bookings/pages/BookingForm.vue`
2. Commit: `git commit -m "feat(sprint5): BookingForm.vue - walk-in/customer/guest modes"`

---

## Task 5: BookingList.vue — Admin Booking Table

**File:** `resources/js/features/bookings/pages/BookingList.vue`

Table columns: Booking#, Kendaraan, Customer, Tanggal Sewa, Durasi, Total, Status, Aksi
- Status badges: confirmed (yellow), active (blue), completed (green), cancelled (gray)
- Filters: status dropdown + search (booking number / customer name)
- Pagination
- Row action: Detail button
- No emoticons; use SVG icons for filter/search

### Steps:
1. Create `resources/js/features/bookings/pages/BookingList.vue`
2. Commit: `git commit -m "feat(sprint5): BookingList.vue - admin booking table with filters"`

---

## Task 6: BookingDetail.vue — Admin Booking Detail

**File:** `resources/js/features/bookings/pages/BookingDetail.vue`

Layout: 2 columns
- Left: Booking info (number, vehicle, customer, dates, total, notes), status timeline
- Right: Status control panel (change status buttons), linked contract info card

Status control:
- confirmed → active button, cancelled button
- active → completed button, cancelled button
- completed/cancelled → read-only

Contract info: contract number, status, agreed return date, link to contract (Sprint 6)

No emoticons. SVG icons for status, info, vehicle, user sections.

### Steps:
1. Create `resources/js/features/bookings/pages/BookingDetail.vue`
2. Commit: `git commit -m "feat(sprint5): BookingDetail.vue - booking detail + status control"`

---

## Task 7: Customer Portal — Booking History

**File:** `resources/js/features/dashboard/pages/CustomerDashboard.vue`

Existing CustomerDashboard placeholder needs to be replaced with actual customer portal.

Sections:
1. Welcome header (user name)
2. Stats: total bookings, active booking, completed bookings
3. Recent bookings table: Booking#, Kendaraan, Tanggal, Status, Total
4. If no bookings: empty state with "Pesan Kendaraan" CTA

Backend: Add customer booking data to `CustomerDashboard` Inertia response via route.
Update customer dashboard route to pass booking data:
```php
Route::get('dashboard', function () {
    $user = auth()->user();
    $bookings = \App\Models\Booking::with('vehicle')
        ->where('user_id', $user->id)
        ->latest()
        ->take(10)
        ->get();
    return Inertia::render('dashboard/pages/CustomerDashboard', [
        'bookings' => $bookings,
    ]);
})->name('dashboard');
```

### Steps:
1. Update customer dashboard route
2. Overwrite `resources/js/features/dashboard/pages/CustomerDashboard.vue`
3. Commit: `git commit -m "feat(sprint5): CustomerDashboard.vue - customer booking history portal"`

---

## Task 8: Feature Tests — Booking Frontend Flow

**File:** `tests/Feature/BookingFrontendTest.php`

Tests:
1. Home page loads with available vehicles
2. Admin booking list page loads with correct data
3. Admin booking detail shows booking info and contract
4. Admin booking form page loads
5. Customer dashboard shows their bookings
6. Customer cannot access another customer's booking

### Steps:
1. Create `tests/Feature/BookingFrontendTest.php`
2. Run: `php artisan test tests/Feature/BookingFrontendTest.php --no-coverage`
3. Run: `php artisan test --no-coverage` (full suite)
4. Commit: `git commit -m "test(sprint5): BookingFrontendTest - 6 tests passing"`

---

## Task 9: Final Verification + Tag

1. Run: `php artisan test --no-coverage` — expect 55+ tests
2. Tag: `git tag sprint-5-complete`
3. Update task.md

---

## Definition of Done

- [ ] GuestLayout: sticky navbar, footer, no emoticons ✅
- [ ] VehicleCard: photo, specs, price, booking CTA ✅
- [ ] Home.vue: hero + features + catalog + price sim ✅
- [ ] BookingForm.vue: 3 modes (walkin/customer/guest) ✅
- [ ] BookingList.vue: table + filters + pagination ✅
- [ ] BookingDetail.vue: detail + status control + contract link ✅
- [ ] CustomerDashboard.vue: booking history ✅
- [ ] 6+ feature tests passing ✅
- [ ] 55+ total tests passing ✅
- [ ] All committed ✅
