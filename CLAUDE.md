# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# Development
php artisan serve          # Backend (port 8000)
npm run dev                # Frontend Vite HMR
php artisan reverb:start   # WebSocket server (real-time notifications)

# Build
npm run build

# Testing — Pest PHP, SQLite :memory: (defined in phpunit.xml)
php artisan test                                    # All tests
php artisan test --filter=BookingTest               # Single test file
php artisan test tests/Feature/BookingTest.php      # Explicit path
php artisan test --filter="test creates booking"    # Single test case

# Database
php artisan migrate:fresh --seed                    # Reset + seed all data
php artisan db:seed --class=DummyDataSeeder         # Seed dummy transactions only

# Custom commands
php artisan app:check-overdue                       # Check late contracts + notify staff
```

**Key env notes:**
- Dev DB: PostgreSQL (`DB_CONNECTION=pgsql`, database `maju_jaya_rental`)
- Test DB: SQLite in-memory (overridden in `phpunit.xml` — no extra config needed)
- `ilike` is used in repositories (PostgreSQL case-insensitive) — tests work because SQLite treats `ilike` as `like`
- Reverb WebSocket is optional for local dev; notification errors are silenced in controller try/catch
- Feature tests are written in **Pest** syntax (`uses(RefreshDatabase::class)`, `beforeEach`, plain `it`/`test` closures), not PHPUnit test classes — follow the existing files' style when adding tests

## Architecture

### Backend: Service-Repository Pattern

```
Controller → Service → Repository → Model
```

- **Controllers** (`app/Http/Controllers/`) handle HTTP, validation, and redirect. Thin — no business logic.
- **Services** (`app/Services/`) hold all business logic (availability checks, status transitions, calculations).
- **Repositories** (`app/Repositories/`) encapsulate all Eloquent queries. Only 3 exist: `BookingRepository`, `ContractRepository`, `VehicleRepository`.
- **Models** (`app/Models/`) define relationships and casts only.

### Roles & Authorization

Three roles via **Spatie Laravel-Permission**: `owner`, `admin`, `customer`.

- Route groups in `routes/web.php` are prefixed by role: `/owner/...`, `/admin/...`, `/customer/...`
- Owner and Admin share the same feature routes (vehicles, bookings, contracts, customers) — **these routes are duplicated** in both groups
- Controllers detect which prefix to redirect to via: `$prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';`
- Middleware: `role:owner`, `role:admin`, `role:customer` from Spatie

### Frontend: Feature-Based Vue 3 + Inertia

```
resources/js/
├── features/<feature>/pages/     # Inertia page components
├── features/<feature>/components/ # Feature-local components
└── shared/
    ├── layouts/AdminLayout.vue   # Main layout with collapsible sidebar + NotificationBell
    └── components/NotificationBell.vue
```

- All admin/owner pages use `<AdminLayout>` which exposes a `#topbar-actions` slot
- The layout reads `$page.props.auth.role_prefix` (`owner`|`admin`|`customer`) for nav links and route building
- **No shared composables exist yet** — `formatRupiah`, `formatDate`, and status helpers are copy-pasted across ~12 files

### Shared Inertia Props (HandleInertiaRequests.php)

Every page receives:
```js
$page.props.auth          // { user, role, role_prefix }
$page.props.notifications // Last 10 unread notifications
$page.props.unread_notifications_count
$page.props.flash         // { success, error }
```

### Booking & Contract Lifecycle

```
Booking created → status: confirmed → Contract auto-created (pending)
Booking active  → Contract: confirmed (after documents uploaded)
Booking completed ← unit returned → Contract: returned → closed
```

`late_fee_per_day` is **snapshot** from `settings` table at contract creation — changing settings never retroactively affects existing contracts.

### Real-time Notifications

Laravel Reverb (WebSocket). Notifications sent to `owner` + `admin` users on booking create, status change, overdue. The `NotificationBell.vue` in the layout polls via Reverb channel `App.Models.User.{id}`.

## Design System — Neo Brutalism

CSS classes defined in `resources/css/app.css`. Use these, never raw Tailwind for UI:

| Class | Purpose |
|---|---|
| `nb-card` | Card with black border + shadow |
| `nb-btn`, `nb-btn-primary/dark/danger/outline/success` | Buttons |
| `nb-btn-sm`, `nb-btn-lg` | Size modifiers |
| `nb-input` | Text inputs + selects |
| `nb-label` | Form labels |
| `nb-table`, `nb-table-wrapper` | Tables |
| `nb-badge`, `nb-badge-green/yellow/blue/red/gray/orange/purple` | Status pills |
| `nb-alert`, `nb-alert-success/danger` | Alert banners |
| `nb-modal-overlay`, `nb-modal`, `nb-modal-header/body/footer` | Modals |
| `nb-stat-card`, `stat-label`, `stat-value` | Dashboard metric cards |
| `nb-section-title` | Section headings inside cards |
| `nb-sidebar`, `nb-main-content`, `nb-topbar`, `nb-page-content` | Layout skeleton |

CSS vars: `--color-yellow`, `--shadow-sm/md/lg`, `--font-mono` (Space Mono), `--font-sans` (Space Grotesk).

## Key Patterns

**Adding a new admin/owner route:** Add to **both** `owner` and `admin` groups in `routes/web.php` (known duplication).

**Booking number format:** `BK-YYYY-NNN` (e.g. `BK-2026-001`). Contract: `KTR-YYYY-NNN`. Both generated in their respective Services.

**Customer CRUD:** Uses inline modal in `CustomerList.vue` — no separate create/edit page. `CustomerController` only needs `index, show, store, update, destroy`. The resource route should use `->except(['create', 'edit'])`.

**File uploads:** Stored via Laravel local storage at `storage/app/public`. Frontend references via `/storage/<file_path>`. Run `php artisan storage:link` after fresh setup.

**Seeder accounts (from DummyDataSeeder/OwnerSeeder):**
- Owner: `owner@majujaya.com` / `password`
- Admin: `admin@majujaya.com` / `password`
- Customer examples: created via `DummyDataSeeder`
