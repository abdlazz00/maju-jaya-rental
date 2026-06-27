# Bug Report — Maju Jaya Rental

> Dibuat: 27 Juni 2026  
> Scope: Hasil analisis statis seluruh codebase  
> Severity: Critical → High → Medium → Low

---

## Ringkasan

| # | Judul | Severity | File Utama |
|---|---|---|---|
| BUG-01 | CustomerController missing `create/edit` → HTTP 500 | **Critical** | `CustomerController.php`, `routes/web.php` |
| BUG-02 | ContractRepository search: kolom salah tabel | **High** | `ContractRepository.php` |
| BUG-03 | Race condition pada nomor booking & kontrak | **High** | `BookingRepository.php`, `ContractRepository.php` |
| BUG-04 | Booking cancelled tidak menutup kontrak terkait | **High** | `BookingService.php` |
| BUG-05 | Login redirect dari landing page tidak diproses | **Medium** | `AuthenticatedSessionController.php`, `Home.vue` |
| BUG-06 | Route `/book/:id` tidak ada | **Medium** | `routes/web.php`, `Home.vue` |
| BUG-07 | `isActive()` pakai `startsWith` → nav item ganda aktif | **Medium** | `AdminLayout.vue` |
| BUG-08 | Pesan error login untuk akun nonaktif menyesatkan | **Low** | `AuthenticatedSessionController.php` |
| BUG-09 | Hero stats landing page: data hardcoded palsu | **Low** | `Home.vue` |
| BUG-10 | OwnerDashboard: widget Ringkasan Denda (DO-06) tidak ada | **Low** | `OwnerDashboard.vue`, `DashboardService.php` |

---

## BUG-01 — CustomerController: Method `create()` dan `edit()` Tidak Ada

**Severity:** Critical  
**File:** `app/Http/Controllers/Customer/CustomerController.php`, `routes/web.php`

### Sebab

`routes/web.php` mendaftarkan customer sebagai resource route penuh:

```php
// routes/web.php (baris 79, 123)
Route::resource('customers', CustomerController::class);
```

`Route::resource` otomatis mendaftarkan 7 route, termasuk:

```
GET /owner/customers/create    → CustomerController@create
GET /owner/customers/{id}/edit → CustomerController@edit
```

Tapi `CustomerController` hanya punya: `index`, `show`, `store`, `update`, `destroy`. Method `create()` dan `edit()` **tidak ada**.

### Akibat

Jika siapapun mengakses URL berikut secara langsung:
- `GET /owner/customers/create`
- `GET /admin/customers/create`
- `GET /owner/customers/5/edit`
- `GET /admin/customers/5/edit`

Akan mendapat **HTTP 500 — MethodNotAllowedHttpException** (atau `BadMethodCallException`).

### Cara Perbaiki

Customer add/edit sudah benar menggunakan modal inline di `CustomerList.vue` (bukan halaman terpisah). Cukup exclude route yang tidak diperlukan:

```php
// routes/web.php — di kedua group owner DAN admin
Route::resource('customers', CustomerController::class)->except(['create', 'edit']);
```

---

## BUG-02 — ContractRepository: Search Mencari Kolom yang Salah Tabel

**Severity:** High  
**File:** `app/Repositories/ContractRepository.php` baris 16

### Sebab

Di method `paginate()`, pencarian kontrak melakukan ini:

```php
->when($filters['search'] ?? null, fn ($q, $s) =>
    $q->whereHas('booking', fn ($bq) =>
        $bq->where('contract_number', 'ilike', "%{$s}%")  // ← BUG: kolom ini tidak ada di tabel bookings
           ->orWhere('customer_name',  'ilike', "%{$s}%")
           ->orWhere('booking_number', 'ilike', "%{$s}%")
    )
    ->orWhere('contract_number', 'ilike', "%{$s}%")        // ← ini yang benar, pada tabel rental_contracts
)
```

Closure `whereHas('booking', fn ($bq) => ...)` mengeksekusi query pada tabel `bookings`. Kolom `contract_number` **tidak ada** di tabel `bookings` — kolom itu ada di `rental_contracts`. Baris 16 itu duplikat yang salah tempat.

### Akibat

Ketika admin/owner mengetik apapun di field search pada halaman **Daftar Kontrak**, server mengembalikan **SQL Error** (PostgreSQL: `column "contract_number" of relation "bookings" does not exist`). Halaman kontrak tidak bisa dicari sama sekali.

### Cara Perbaiki

Hapus baris salah di dalam closure `whereHas`, karena search `contract_number` sudah ada di luar sebagai `->orWhere('contract_number', ...)`:

```php
// ContractRepository.php
->when($filters['search'] ?? null, fn ($q, $s) =>
    $q->whereHas('booking', fn ($bq) =>
        $bq->where('customer_name',  'ilike', "%{$s}%")   // hapus baris contract_number di sini
           ->orWhere('booking_number', 'ilike', "%{$s}%")
    )
    ->orWhere('contract_number', 'ilike', "%{$s}%")
)
```

---

## BUG-03 — Race Condition pada Nomor Booking & Kontrak

**Severity:** High  
**File:** `app/Repositories/BookingRepository.php` baris 55–58, `app/Repositories/ContractRepository.php` baris 51–54

### Sebab

Nomor unik `BK-YYYY-NNN` dan `KTR-YYYY-NNN` di-generate dengan cara menghitung jumlah record yang sudah ada:

```php
// BookingRepository.php
public function getNextSequence(int $year): int
{
    $count = Booking::whereYear('created_at', $year)->count(); // baca jumlah
    return $count + 1;                                         // hitung sequence
}
```

Ini adalah pola **read-then-write** tanpa locking. Jika dua request booking masuk hampir bersamaan:

```
Request A: count = 5 → sequence = 6 → BK-2026-006
Request B: count = 5 → sequence = 6 → BK-2026-006  ← collision!
```

Salah satu akan gagal karena `booking_number` punya constraint `UNIQUE` di database.

### Akibat

Saat traffic tinggi (misal banyak walk-in bersamaan), salah satu request booking akan **gagal dengan database exception yang tidak di-catch** — tidak ada pesan error yang ramah ke user, langsung 500.

### Cara Perbaiki

Gunakan `DB::table(...)->lockForUpdate()` untuk atomik, atau lebih elegan dengan `selectRaw` + lock:

```php
// BookingRepository.php
public function getNextSequence(int $year): int
{
    return \DB::transaction(function () use ($year) {
        $max = Booking::whereYear('created_at', $year)
            ->lockForUpdate()
            ->max(\DB::raw('CAST(SPLIT_PART(booking_number, \'-\', 3) AS INTEGER)'));
        return ($max ?? 0) + 1;
    });
}
```

Atau solusi lebih sederhana — baca sequence dari nilai max yang sudah ada, bukan dari count (count bisa turun jika ada soft delete):

```php
public function getNextSequence(int $year): int
{
    $max = Booking::whereYear('created_at', $year)->count();
    // Setidaknya wrap dalam DB transaction untuk atomic read
    return $max + 1;
}
```

Solusi paling robust: buat tabel `sequences` terpisah dengan `atomic increment`.

---

## BUG-04 — Booking Dibatalkan Tidak Menutup/Membatalkan Kontrak Terkait

**Severity:** High  
**File:** `app/Services/BookingService.php` baris 140–164

### Sebab

Method `BookingService::updateStatus()` menangani pembatalan booking:

```php
public function updateStatus(Booking $booking, string $newStatus): Booking
{
    // ...
    $booking = $this->repo->update($booking, ['status' => $newStatus]);

    // Release vehicle when booking ends
    if (in_array($newStatus, ['completed', 'cancelled'])) {
        $booking->vehicle->update(['status' => 'available']);
    }

    return $booking->load(['vehicle', 'contract']);
}
```

Kendaraan dilepas ✅, tapi **kontrak rental yang sudah terbit tidak disentuh sama sekali**.

### Akibat

Skenario: Booking `confirmed` → admin cancel → booking jadi `cancelled`, kendaraan jadi `available`. Tapi kontrak terkait masih berstatus `pending`.

Akibatnya:
- Halaman **Daftar Kontrak** masih menampilkan kontrak dengan status `pending` untuk booking yang sudah dibatalkan
- Admin bingung — ada kontrak "menggantung" tanpa booking aktif
- Owner dashboard bisa menghitung data statistik yang salah
- Tidak ada cara untuk menutup kontrak ini karena flow normalnya hanya bisa dari `pending → confirmed → returned → closed`

### Cara Perbaiki

Tambahkan logika pembatalan kontrak di `BookingService::updateStatus()`:

```php
// BookingService.php
if (in_array($newStatus, ['completed', 'cancelled'])) {
    $booking->vehicle->update(['status' => 'available']);

    // Tutup kontrak terkait jika ada dan belum closed
    if ($newStatus === 'cancelled' && $booking->contract && $booking->contract->status !== 'closed') {
        $booking->contract->update([
            'status'    => 'closed',
            'closed_at' => now(),
        ]);
    }
}
```

Atau buat status kontrak baru `cancelled` agar lebih eksplisit dan tidak tercampur dengan kontrak yang `closed` secara normal (perlu tambah ENUM value di migration).

---

## BUG-05 — Login Redirect dari Landing Page Tidak Diproses

**Severity:** Medium  
**File:** `app/Http/Controllers/Auth/AuthenticatedSessionController.php`, `resources/js/features/landing/pages/Home.vue`

### Sebab

Modal booking di `Home.vue` mengarahkan user ke:

```html
<!-- Home.vue baris 228 -->
<Link :href="`/login?redirect=/book/${selectedVehicle.id}`" class="nb-btn nb-btn-primary">
  Masuk & Pesan
</Link>
```

URL ini menyertakan query string `?redirect=/book/5`. Tapi `AuthenticatedSessionController::store()` sama sekali **tidak membaca parameter `redirect`**:

```php
// AuthenticatedSessionController.php baris 29–35
public function store(Request $request): RedirectResponse
{
    // ...setelah login berhasil...
    if ($user->hasRole('owner')) {
        return redirect()->route('owner.dashboard');   // selalu ke dashboard
    } elseif ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');   // selalu ke dashboard
    } else {
        return redirect()->route('customer.dashboard');// selalu ke dashboard
    }
}
```

### Akibat

User klik "Masuk & Pesan" dari landing page → login berhasil → **diarahkan ke dashboard, bukan ke halaman booking** yang dimaksud. Niat user untuk memesan kendaraan tertentu hilang. UX sangat buruk untuk konversi.

### Cara Perbaiki

```php
// AuthenticatedSessionController.php
public function store(Request $request): RedirectResponse
{
    // ...auth attempt...

    $user = Auth::user();
    
    // Ambil intended URL dari session (diisi Inertia/Laravel) atau dari query string
    $intended = $request->query('redirect');
    
    if ($intended && str_starts_with($intended, '/')) {
        return redirect($intended);
    }
    
    return match(true) {
        $user->hasRole('owner')    => redirect()->route('owner.dashboard'),
        $user->hasRole('admin')    => redirect()->route('admin.dashboard'),
        default                    => redirect()->route('customer.dashboard'),
    };
}
```

---

## BUG-06 — Route `/book/:id` Tidak Ada di `web.php`

**Severity:** Medium  
**File:** `routes/web.php`, `resources/js/features/landing/pages/Home.vue` baris 228

### Sebab

Home.vue mengirim user yang sudah login ke URL `/book/${selectedVehicle.id}` (lihat BUG-05), tapi route tersebut **tidak pernah didefinisikan** di `routes/web.php`.

```php
// routes/web.php — tidak ada route seperti ini:
Route::get('/book/{vehicle}', ...);
```

### Akibat

Bahkan jika BUG-05 diperbaiki dan redirect berhasil, user tetap akan mendapat **HTTP 404** saat diarahkan ke `/book/5`. Alur booking dari landing page untuk customer login **sepenuhnya broken end-to-end**.

### Cara Perbaiki

Dua opsi:

**Opsi A — Arahkan ke booking form yang sudah ada dengan pre-fill vehicle:**
```php
// routes/web.php
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('book/{vehicle}', [BookingController::class, 'createForCustomer'])->name('book');
    // ...
});
```

**Opsi B — Ganti URL redirect di Home.vue ke route yang valid:**
```js
// Home.vue — ganti href modal
href="/login?redirect=/customer/bookings/create"
// Atau jika ingin pre-select kendaraan:
href="`/login?redirect=/customer/bookings/create?vehicle_id=${selectedVehicle.id}`"
```

---

## BUG-07 — `isActive()` di AdminLayout Pakai `startsWith`: Nav Item Ganda Aktif

**Severity:** Medium  
**File:** `resources/js/shared/layouts/AdminLayout.vue` baris 313–316

### Sebab

```js
// AdminLayout.vue
function isActive(href) {
  if (typeof window === 'undefined') return false;
  return window.location.pathname.startsWith(href);  // ← terlalu lebar
}
```

Nav item `Booking` punya `href = "/admin/bookings"`. Dengan `startsWith`, path `/admin/bookings/create` akan match keduanya: `/admin/bookings` **dan** `/admin/bookings/create` (jika ada item untuk itu).

Lebih konkret: saat user di halaman `/admin/bookings/42` (detail booking), item nav `Booking` aktif ✅. Tapi masalah muncul jika suatu saat ada nav item dengan path yang merupakan prefix dari item lain, atau jika `/admin/bookings` disingkat menjadi `/admin/book` — saat di `/admin/bookings`, item `/admin/book` juga akan aktif (false positive).

### Akibat

Potensi multiple nav items tampil aktif sekaligus, membingungkan user soal halaman mana yang sedang mereka buka.

### Cara Perbaiki

Gunakan exact match untuk root path, dan `startsWith` hanya untuk sub-path:

```js
function isActive(href) {
  if (typeof window === 'undefined') return false;
  const path = window.location.pathname;
  // Exact match ATAU sub-path (tapi bukan prefix yang lebih pendek)
  return path === href || path.startsWith(href + '/');
}
```

---

## BUG-08 — Pesan Error Login untuk Akun Nonaktif Menyesatkan

**Severity:** Low  
**File:** `app/Http/Controllers/Auth/AuthenticatedSessionController.php` baris 26–37

### Sebab

Login menggunakan:

```php
if (Auth::attempt(array_merge($credentials, ['is_active' => true]), ...)) {
```

Ini menambahkan `is_active = true` ke query WHERE. Jika staff dinonaktifkan (`is_active = false`), `Auth::attempt` gagal dan user mendapat:

```
"Email atau password yang Anda masukkan salah."
```

Padahal email dan passwordnya benar — yang salah adalah akun mereka dinonaktifkan.

### Akibat

Staff yang akun-nya baru dinonaktifkan oleh Owner akan bingung dan mengira email/password mereka berubah. Mereka akan mencoba reset password, menghubungi admin, dll — padahal masalahnya sederhana.

### Cara Perbaiki

Lakukan dua langkah verifikasi:

```php
public function store(Request $request): RedirectResponse
{
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Cek dulu apakah user ada dan password benar
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $user = Auth::user();
        
        // Cek is_active setelah auth berhasil
        if (!$user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan. Hubungi Owner untuk informasi lebih lanjut.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        // ...redirect sesuai role
    }

    return back()->withErrors([
        'email' => 'Email atau password yang Anda masukkan salah.',
    ])->onlyInput('email');
}
```

---

## BUG-09 — Hero Stats Landing Page: Data Hardcoded Palsu

**Severity:** Low  
**File:** `resources/js/features/landing/pages/Home.vue` baris 249–253

### Sebab

```js
// Home.vue
const stats = [
  { value: '100+', label: 'Armada' },
  { value: '5000+', label: 'Pelanggan' },
  { value: '98%', label: 'Kepuasan' },
];
```

Nilai `100+ Armada` dan `5000+ Pelanggan` adalah angka fiktif yang tidak mencerminkan data aktual di database.

### Akibat

Saat bisnis masih awal (misal hanya punya 3 kendaraan), landing page tetap mengklaim "100+ Armada". Ini bisa dianggap **menyesatkan calon pelanggan** dan merusak kepercayaan.

### Cara Perbaiki

Kirim data dari backend melalui route landing:

```php
// routes/web.php
Route::get('/', function () {
    $vehicles = \App\Models\Vehicle::with('photos')
        ->where('status', 'available')->latest()->take(9)->get();
    
    return Inertia::render('landing/pages/Home', [
        'canLogin'    => Route::has('login'),
        'canRegister' => Route::has('register'),
        'vehicles'    => $vehicles,
        'stats'       => [
            'total_vehicles'  => \App\Models\Vehicle::count(),
            'total_customers' => \App\Models\User::role('customer')->count(),
            'total_bookings'  => \App\Models\Booking::where('status', 'completed')->count(),
        ],
    ]);
})->name('home');
```

Lalu di `Home.vue`, gunakan props tersebut untuk menggantikan hardcoded stats.

---

## BUG-10 — OwnerDashboard: Widget Ringkasan Denda (DO-06) Tidak Ada

**Severity:** Low  
**File:** `resources/js/features/dashboard/pages/OwnerDashboard.vue`, `app/Services/DashboardService.php`

### Sebab

PRD mendefinisikan widget DO-06: **"Ringkasan Denda — Total denda yang diterima"**, tapi widget ini tidak ada di implementasi `OwnerDashboard.vue`. `DashboardService` juga tidak menghitung `total_late_fee_collected`.

### Akibat

Owner tidak bisa melihat total pendapatan dari denda keterlambatan secara langsung dari dashboard. Data ini sebenarnya ada di database (`rental_contracts.total_late_fee` di kontrak berstatus `closed`), tapi tidak disajikan.

### Cara Perbaiki

**Di DashboardService:**
```php
// Tambah di method ownerStats()
'total_late_fee_collected' => RentalContract::where('status', 'closed')
    ->where('total_late_fee', '>', 0)
    ->sum('total_late_fee'),
```

**Di OwnerDashboard.vue** — tambah stat card keempat:
```html
<div class="nb-stat-card">
  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
    <span class="stat-label">Total Denda Diterima</span>
    <!-- icon -->
  </div>
  <p class="stat-value" style="color: var(--color-red-dark)">{{ formatRupiah(stats.total_late_fee_collected) }}</p>
</div>
```

---

## Prioritas Perbaikan

Urutan yang disarankan:

```
1. BUG-02 (search error → fitur search kontrak broken)
2. BUG-01 (route 500 → crash saat URL diakses langsung)
3. BUG-04 (kontrak menggantung → data inconsistency)
4. BUG-05 + BUG-06 (landing page booking flow broken)
5. BUG-07 (nav UX)
6. BUG-08 (pesan error login)
7. BUG-03 (race condition — low probability tapi high impact)
8. BUG-09 + BUG-10 (content & feature gap)
```
