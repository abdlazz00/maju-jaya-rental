# Sprint Plan — Maju Jaya Rental

| | |
|---|---|
| **Versi** | 1.0 |
| **Tanggal** | 25 Juni 2026 |
| **Developer** | Solo Developer |
| **Kapasitas** | Full-time, 8 jam/hari, 5 hari/minggu |
| **Durasi Sprint** | 1 Minggu per Sprint |
| **Estimasi** | Story Points: XS=1, S=2, M=3, L=5, XL=8 |
| **Total Sprint** | 9 Sprint (~9 Minggu) |

---

## Definition of Done (DoD)

Sebuah task/sprint dianggap **Done** jika:
- ✅ Fitur dapat diakses dan berfungsi di browser tanpa error fatal
- ✅ Semua Pest/Dusk feature test yang relevan **passing**
- ✅ Kode sudah di-commit ke repository dengan pesan commit yang deskriptif
- ✅ Tidak ada regression pada fitur sprint sebelumnya

---

## Estimasi Story Points

| Label | Poin | Deskripsi |
|---|---|---|
| XS | 1 | Perubahan kecil, konfigurasi, atau task trivial |
| S | 2 | Fitur sederhana, 1–2 jam pengerjaan |
| M | 3 | Fitur medium, 3–4 jam pengerjaan |
| L | 5 | Fitur kompleks, setengah hari atau lebih |
| XL | 8 | Fitur sangat kompleks, butuh hampir 1 hari penuh |

> Kapasitas per sprint (1 minggu, full-time): ~**40 poin**

---

## Ringkasan Sprint

| Sprint | Fokus | Total SP |
|---|---|---|
| Sprint 1 | Project Setup & Boilerplate | 21 |
| Sprint 2 | Database, Auth & Role System | 30 |
| Sprint 3 | Kelola Kendaraan (BE + FE) | 33 |
| Sprint 4 | Booking Flow — Backend | 35 |
| Sprint 5 | Booking Flow — Frontend & Landing Page | 36 |
| Sprint 6 | Kontrak Rental & Dokumen | 38 |
| Sprint 7 | Dashboard, Notifikasi & Real-time | 35 |
| Sprint 8 | Kelola Staff, Customer & Pengaturan | 30 |
| Sprint 9 | Testing, Polish & Deployment | 32 |
| **Total** | | **~290 SP** |

---

## Sprint 1 — Project Setup & Boilerplate
**Durasi:** Minggu 1 | **Target SP:** 21

### Tujuan
Menyiapkan seluruh fondasi teknis project agar Sprint 2+ bisa langsung fokus ke fitur.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 1.1 | Install Laravel 12 via Composer | BE | XS (1) | Laravel berhasil jalan di `php artisan serve` |
| 1.2 | Install & konfigurasi Vue.js + Inertia.js | FE | S (2) | Halaman Vue pertama berhasil render via Inertia |
| 1.3 | Install & konfigurasi PrimeVue + tema | FE | S (2) | Komponen PrimeVue (Button, DataTable) muncul |
| 1.4 | Setup Neo Brutalism theme (CSS variables, font, warna, border style) | FE | M (3) | Design token tersedia, contoh komponen sesuai style |
| 1.5 | Install & konfigurasi Motion.js | FE | XS (1) | Animasi fade-in berjalan pada dummy komponen |
| 1.6 | Install Spatie Laravel-Permission | BE | S (2) | Migration Spatie berhasil, tabel roles tersedia |
| 1.7 | Install & konfigurasi Laravel Reverb | BE | S (2) | Reverb WebSocket server bisa dijalankan |
| 1.8 | Install barryvdh/laravel-dompdf | BE | XS (1) | Route test `/pdf-test` menghasilkan file PDF |
| 1.9 | Konfigurasi storage & symlink (`storage:link`) | BE | XS (1) | File yang diupload bisa diakses via URL publik |
| 1.10 | Setup struktur folder Feature-Based (BE & FE) | BE+FE | M (3) | Folder `features/`, `Services/`, `Repositories/` terbentuk |
| 1.11 | Setup Pest PHP untuk testing | BE | S (2) | `php artisan test` berjalan tanpa error |
| 1.12 | Init Git repository + `.gitignore` | DevOps | XS (1) | Repo ada, `.env` tidak ter-commit |

**Total Sprint 1: 21 SP**

---

## Sprint 2 — Database, Auth & Role System
**Durasi:** Minggu 2 | **Target SP:** 30

### Tujuan
Membangun fondasi data (seluruh migration) dan sistem autentikasi lengkap dengan role-based access.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 2.1 | Buat migration: `users` (extend dengan kolom tambahan) | BE | S (2) | Migration berhasil, tabel ada di DB |
| 2.2 | Buat migration: `vehicles` | BE | S (2) | Migration berhasil |
| 2.3 | Buat migration: `vehicle_photos` | BE | XS (1) | Migration berhasil |
| 2.4 | Buat migration: `bookings` | BE | S (2) | Migration berhasil |
| 2.5 | Buat migration: `rental_contracts` | BE | S (2) | Migration berhasil |
| 2.6 | Buat migration: `contract_documents` | BE | XS (1) | Migration berhasil |
| 2.7 | Buat migration: `settings` | BE | XS (1) | Migration berhasil |
| 2.8 | Buat semua Model + Relationship + SoftDeletes | BE | M (3) | Relationship `hasMany`, `belongsTo` terdefinisi & teruji |
| 2.9 | Seeder: Role (owner, admin, customer) + Owner pertama | BE | S (2) | `db:seed` berhasil, owner bisa login |
| 2.10 | Seeder: Settings default | BE | XS (1) | Settings default tersimpan di DB |
| 2.11 | Implementasi Register Customer (Controller + Service) | BE | M (3) | API register berfungsi, role `customer` ter-assign |
| 2.12 | Implementasi Login (Sanctum session-based) | BE | S (2) | Login berhasil, session aktif |
| 2.13 | Implementasi Logout | BE | XS (1) | Session ter-destroy |
| 2.14 | Vue: Halaman Login (form + validasi + animasi) | FE | M (3) | Login dari browser berfungsi, redirect sesuai role |
| 2.15 | Vue: Halaman Register Customer | FE | M (3) | Register dari browser berfungsi |
| 2.16 | Middleware role-based (Owner/Admin/Customer guard) | BE | S (2) | Route `/admin/*` hanya bisa diakses admin/owner |
| 2.17 | Feature test: Auth (register, login, logout, middleware) | Test | S (2) | Semua test passing |

**Total Sprint 2: 30 SP**

---

## Sprint 3 — Kelola Kendaraan
**Durasi:** Minggu 3 | **Target SP:** 33

### Tujuan
Fitur manajemen kendaraan lengkap (CRUD + foto) dari sisi Backend dan Frontend.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 3.1 | VehicleRepository: CRUD query | BE | M (3) | Repository methods tersedia & teruji |
| 3.2 | VehicleService: business logic (validasi, status, foto limit) | BE | M (3) | Service methods tersedia, foto limit 5 ter-enforce |
| 3.3 | VehicleController: index, show, store, update, destroy | BE | M (3) | Semua route `/admin/vehicles` berfungsi |
| 3.4 | VehiclePhotoService: upload, delete, reorder (max 5) | BE | M (3) | Upload foto berhasil, error jika > 5 foto |
| 3.5 | VehiclePolicy: otorisasi akses | BE | S (2) | Unauthorized request di-reject |
| 3.6 | Vue: `VehicleList.vue` — tabel + filter + pagination | FE | L (5) | List kendaraan tampil dengan filter & pagination |
| 3.7 | Vue: `VehicleForm.vue` — tambah & edit kendaraan | FE | L (5) | Form add/edit berfungsi dengan validasi |
| 3.8 | Vue: `VehiclePhotoUpload.vue` — drag & drop, preview, max 5 | FE | M (3) | Upload foto drag-drop berfungsi, limit 5 ter-enforce di UI |
| 3.9 | Vue: `VehicleDetail.vue` — semua atribut + foto carousel | FE | M (3) | Detail kendaraan tampil lengkap |
| 3.10 | Vue: Badge status kendaraan (available/rented/maintenance) | FE | XS (1) | Badge tampil dengan warna sesuai Neo Brutalism |
| 3.11 | Feature test: Vehicle CRUD + foto | Test | S (2) | Semua test passing |

**Total Sprint 3: 33 SP**

---

## Sprint 4 — Booking Flow (Backend)
**Durasi:** Minggu 4 | **Target SP:** 35

### Tujuan
Implementasi seluruh logika backend booking: create (customer/guest/walk-in), transisi status, auto-confirm, auto-terbit kontrak.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 4.1 | BookingRepository: CRUD + query by status/tanggal | BE | M (3) | Repository tersedia |
| 4.2 | BookingService: generate `booking_number` (BK-YYYY-NNN) | BE | S (2) | Nomor booking unik & format benar |
| 4.3 | BookingService: validasi ketersediaan kendaraan | BE | M (3) | Error jika kendaraan tidak `available` |
| 4.4 | BookingService: create booking (customer login) | BE | M (3) | Booking terbuat, status `confirmed`, kendaraan → `rented` |
| 4.5 | BookingService: create booking (guest mode) | BE | M (3) | Booking terbuat dengan `user_id = null` |
| 4.6 | BookingService: create booking walk-in (by admin) | BE | M (3) | Admin bisa buat booking, `booked_by_admin = true` |
| 4.7 | BookingService: transisi status (active, completed, cancelled) | BE | M (3) | Status berubah sesuai alur, kendaraan kembali `available` jika `completed`/`cancelled` |
| 4.8 | ContractService: auto-terbit kontrak saat booking `confirmed` | BE | L (5) | Kontrak terbit otomatis, `contract_number` ter-generate (KTR-YYYY-NNN) |
| 4.9 | ContractRepository: query kontrak | BE | S (2) | Repository tersedia |
| 4.10 | BookingController: store, update status, cancel | BE | M (3) | Route booking di admin berfungsi |
| 4.11 | BookingPolicy: otorisasi | BE | XS (1) | Policy terdefinisi |
| 4.12 | Feature test: Booking (create, status transition, auto-contract) | Test | M (3) | Semua test passing |

**Total Sprint 4: 35 SP**

---

## Sprint 5 — Booking Flow (Frontend) & Landing Page
**Durasi:** Minggu 5 | **Target SP:** 36

### Tujuan
Membangun Landing Page publik + form booking (login/guest) + simulasi harga + halaman kelola booking di admin panel.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 5.1 | Vue: `GuestLayout.vue` — layout landing page (navbar, footer) | FE | M (3) | Layout landing page tersedia |
| 5.2 | Vue: `Home.vue` — hero section + list kendaraan tersedia | FE | L (5) | Landing page tampil, kendaraan tersedia muncul |
| 5.3 | Vue: `VehicleCard.vue` — card kendaraan untuk landing page | FE | S (2) | Card tampil dengan foto, nama, harga, tombol booking |
| 5.4 | Vue: `SimulasiHarga.vue` — kalkulator interaktif sewa + denda | FE | L (5) | User bisa simulasi total biaya + denda N hari |
| 5.5 | Vue: `BookingForm.vue` — form booking mode login | FE | M (3) | Customer login bisa booking dari landing page |
| 5.6 | Vue: `BookingForm.vue` — form booking mode guest | FE | M (3) | Guest bisa booking tanpa login, field data diri muncul |
| 5.7 | Vue: Konfirmasi booking berhasil (success page/modal) | FE | S (2) | Pesan sukses tampil setelah booking |
| 5.8 | Vue: `BookingList.vue` (admin) — tabel + filter + pagination | FE | L (5) | Admin bisa lihat semua booking |
| 5.9 | Vue: `BookingDetail.vue` (admin) — detail + tombol ubah status | FE | M (3) | Admin bisa lihat detail & ubah status booking |
| 5.10 | Vue: `BookingForm.vue` (admin walk-in) — input booking manual | FE | M (3) | Admin bisa buat booking walk-in |
| 5.11 | Vue: Portal customer — riwayat booking + detail kontrak | FE | M (3) | Customer login bisa lihat riwayat booking |
| 5.12 | Feature test: Landing page booking flow (login & guest) | Test | M (3) | Semua test passing |

**Total Sprint 5: 36 SP**

---

## Sprint 6 — Kontrak Rental & Dokumen
**Durasi:** Minggu 6 | **Target SP:** 38

### Tujuan
Implementasi penuh modul kontrak rental: manajemen status kontrak, upload dokumen/foto, kalkulasi denda, dan export PDF.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 6.1 | ContractService: transisi status kontrak (pending → confirmed → returned → closed) | BE | L (5) | Status berubah sesuai alur |
| 6.2 | ContractService: upload dokumen jaminan | BE | M (3) | File tersimpan di storage, record di `contract_documents` |
| 6.3 | ContractService: upload foto pre-handover (maks 10) | BE | M (3) | Upload berhasil, error jika > 10 foto |
| 6.4 | ContractService: upload foto post-return (maks 10) | BE | M (3) | Upload berhasil, error jika > 10 foto |
| 6.5 | DendaService: hitung denda otomatis saat `actual_return_date` diinput | BE | M (3) | `late_days` & `total_late_fee` terhitung benar |
| 6.6 | ContractController: semua endpoint kontrak | BE | M (3) | Route `/admin/contracts` berfungsi |
| 6.7 | PdfService: generate PDF kontrak (DomPDF + template Blade) | BE | L (5) | PDF terbentuk dengan kop surat dari settings |
| 6.8 | Blade template kontrak PDF (layout kop surat + konten) | BE | M (3) | PDF tampil rapi sesuai desain |
| 6.9 | Vue: `ContractList.vue` — tabel kontrak + filter status | FE | M (3) | Admin bisa lihat semua kontrak |
| 6.10 | Vue: `ContractDetail.vue` — detail kontrak + semua dokumen & foto | FE | L (5) | Admin bisa lihat detail lengkap kontrak |
| 6.11 | Vue: `DocumentUpload.vue` — upload dokumen jaminan | FE | S (2) | Upload dokumen dari UI berfungsi |
| 6.12 | Vue: `PhotoUpload.vue` — upload foto pre/post (dengan preview, counter maks) | FE | M (3) | Upload foto dengan preview & batas maks |
| 6.13 | Vue: Tombol "Export PDF" + preview PDF | FE | S (2) | PDF bisa diunduh/dibuka dari browser |
| 6.14 | Feature test: Kontrak (status, upload, denda, PDF) | Test | M (3) | Semua test passing |

**Total Sprint 6: 38 SP**

---

## Sprint 7 — Dashboard, Notifikasi & Real-time
**Durasi:** Minggu 7 | **Target SP:** 35

### Tujuan
Membangun dashboard Owner & Admin yang informatif + sistem notifikasi real-time (Reverb) dan email.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 7.1 | Dashboard data: total pendapatan, booking aktif, kendaraan berjalan | BE | M (3) | API dashboard owner mengembalikan data akurat |
| 7.2 | Dashboard data: grafik pendapatan per bulan (12 bulan) | BE | M (3) | Data chart tersedia dalam format yang bisa dikonsumsi Vue |
| 7.3 | Dashboard data: ranking kendaraan tersibuk | BE | S (2) | Data ranking kendaraan tersedia |
| 7.4 | Dashboard data: admin — booking hari ini, kontrak berjalan, kendaraan available, alert overdue | BE | M (3) | Data dashboard admin tersedia |
| 7.5 | Vue: `OwnerDashboard.vue` — stat cards + grafik + ranking | FE | L (5) | Dashboard owner tampil dengan chart & animasi |
| 7.6 | Vue: `AdminDashboard.vue` — stat cards + alert overdue | FE | M (3) | Dashboard admin tampil dengan alert |
| 7.7 | Vue: `RevenueChart.vue` — bar/line chart pendapatan | FE | M (3) | Chart tampil dengan data real |
| 7.8 | Notification: `NewBookingNotification` (in-app + email) | BE | M (3) | Notifikasi terkirim saat booking baru |
| 7.9 | Notification: `UnitOverdueNotification` (in-app + email) | BE | M (3) | Notifikasi terkirim jika unit melewati `end_date` |
| 7.10 | Notification: `ContractClosedNotification` (in-app + email) | BE | S (2) | Notifikasi terkirim saat kontrak closed |
| 7.11 | Reverb: broadcast event notifikasi ke channel user | BE | M (3) | WebSocket event terbroadcast saat ada notifikasi |
| 7.12 | Vue: `NotificationBell.vue` — badge counter + dropdown | FE | M (3) | Bell icon tampil counter, dropdown muncul dengan list notifikasi |
| 7.13 | Feature test: Notifikasi (in-app, email, broadcast) | Test | S (2) | Semua test passing |

**Total Sprint 7: 35 SP**

---

## Sprint 8 — Kelola Staff, Customer & Pengaturan Sistem
**Durasi:** Minggu 8 | **Target SP:** 30

### Tujuan
Implementasi modul manajemen staff (owner-only), manajemen customer, dan halaman pengaturan sistem.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 8.1 | StaffService: CRUD staff, non-aktifkan, log aktivitas | BE | L (5) | Owner bisa kelola staff, Owner tidak bisa dihapus |
| 8.2 | StaffController: semua endpoint staff | BE | M (3) | Route `/owner/staff` hanya bisa diakses owner |
| 8.3 | Activity Log: catat aksi admin (buat booking, update kontrak, dll) | BE | M (3) | Aktivitas staff tercatat di log |
| 8.4 | CustomerService: CRUD customer, soft delete | BE | S (2) | Admin/owner bisa kelola customer |
| 8.5 | CustomerController: semua endpoint customer | BE | S (2) | Route `/admin/customers` berfungsi |
| 8.6 | SettingService: get & update settings | BE | S (2) | Settings bisa diubah, logo bisa diupload |
| 8.7 | SettingController: endpoint pengaturan | BE | XS (1) | Route `/owner/settings` berfungsi |
| 8.8 | Vue: `StaffList.vue` — tabel + filter + status badge | FE | M (3) | Owner bisa lihat list staff |
| 8.9 | Vue: `StaffForm.vue` — tambah & edit staff | FE | M (3) | Form tambah staff berfungsi, welcome email terkirim |
| 8.10 | Vue: `StaffActivityLog.vue` — log aktivitas per staff | FE | S (2) | Log aktivitas tampil di detail staff |
| 8.11 | Vue: `CustomerList.vue` & `CustomerDetail.vue` | FE | M (3) | Admin bisa kelola customer |
| 8.12 | Vue: `Settings.vue` — form pengaturan (nama, logo, alamat, telepon, tarif denda) | FE | M (3) | Pengaturan bisa diubah & tersimpan |
| 8.13 | Feature test: Staff, Customer, Settings | Test | S (2) | Semua test passing |

**Total Sprint 8: 30 SP**

---

## Sprint 9 — Testing, Polish & Deployment
**Durasi:** Minggu 9 | **Target SP:** 32

### Tujuan
Finalisasi: lengkapi test coverage, polish UI/UX, perbaiki bug, dan deploy ke production.

### Task List

| # | Task | Layer | SP | DoD |
|---|---|---|---|---|
| 9.1 | End-to-end test: Full booking flow (guest + login + walk-in) | Test | L (5) | E2E test passing tanpa error |
| 9.2 | End-to-end test: Kontrak rental (dari confirmed hingga closed + PDF) | Test | L (5) | E2E test passing |
| 9.3 | End-to-end test: Dashboard (data akurat) | Test | M (3) | Data dashboard sesuai DB |
| 9.4 | Bug fixing dari hasil testing | BE+FE | L (5) | Tidak ada bug kritikal |
| 9.5 | UI Polish: konsistensi Neo Brutalism di semua halaman | FE | M (3) | Desain konsisten, tidak ada komponen off-theme |
| 9.6 | Responsive check: mobile & tablet | FE | M (3) | Tampilan bisa digunakan di mobile |
| 9.7 | Optimasi performa: eager loading, caching query dashboard | BE | S (2) | Dashboard load < 2 detik |
| 9.8 | Review & hardening keamanan (mass assignment, policy check) | BE | S (2) | Tidak ada celah mass assignment, policy teraplikasi |
| 9.9 | Setup environment production (.env, storage, queue) | DevOps | S (2) | Aplikasi bisa jalan di server production |
| 9.10 | Deploy ke production server | DevOps | S (2) | Aplikasi live dan bisa diakses |

**Total Sprint 9: 32 SP**

---

## Timeline Ringkas

```
Minggu 1  [Sprint 1] ██████░░░░░░░░░░░░░  Setup & Boilerplate
Minggu 2  [Sprint 2] ████████░░░░░░░░░░░  Database, Auth & Role
Minggu 3  [Sprint 3] █████████░░░░░░░░░░  Kelola Kendaraan
Minggu 4  [Sprint 4] █████████░░░░░░░░░░  Booking Backend
Minggu 5  [Sprint 5] █████████░░░░░░░░░░  Booking Frontend & Landing
Minggu 6  [Sprint 6] ██████████░░░░░░░░░  Kontrak Rental & Dokumen
Minggu 7  [Sprint 7] █████████░░░░░░░░░░  Dashboard & Notifikasi
Minggu 8  [Sprint 8] ████████░░░░░░░░░░░  Staff, Customer & Pengaturan
Minggu 9  [Sprint 9] ████████░░░░░░░░░░░  Testing, Polish & Deploy
```

**Estimasi total durasi: ~9 Minggu**

---

## Catatan

- Setiap akhir sprint, lakukan **sprint review** singkat: cek semua DoD terpenuhi sebelum lanjut ke sprint berikutnya.
- Jika ada sprint yang melebihi kapasitas, task dengan prioritas lebih rendah bisa dipindah ke sprint berikutnya.
- Feature test (Pest) ditulis **berbarengan** dengan implementasi, bukan di akhir.
- Urutan sprint dirancang dengan dependensi: Sprint N+1 selalu bergantung pada fondasi Sprint N.

---

*Dokumen ini merupakan rencana sprint yang bisa disesuaikan seiring progress pengerjaan.*
