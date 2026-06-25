# Product Requirements Document (PRD)
## Sistem Informasi Rental Mobil — Maju Jaya Rental

| | |
|---|---|
| **Versi** | 1.0 |
| **Tanggal** | 25 Juni 2026 |
| **Status** | Draft — Menunggu Review |

---

## Daftar Isi

1. [Overview Produk](#1-overview-produk)
2. [Tech Stack](#2-tech-stack)
3. [Roles & Permissions](#3-roles--permissions)
4. [Desain Database](#4-desain-database)
5. [Alur Status](#5-alur-status)
6. [Fitur Sistem](#6-fitur-sistem)
7. [Sistem Notifikasi](#7-sistem-notifikasi)
8. [Kontrak Rental & PDF](#8-kontrak-rental--pdf)
9. [Struktur Feature Modules](#9-struktur-feature-modules)
10. [Pengaturan Sistem](#10-pengaturan-sistem)
11. [Keputusan Teknis](#11-keputusan-teknis)

---

## 1. Overview Produk

**Maju Jaya Rental** adalah sistem informasi manajemen rental mobil berbasis web yang dirancang untuk mengelola seluruh operasional bisnis rental, mulai dari booking kendaraan oleh pelanggan, pengelolaan kontrak rental, hingga pelaporan finansial untuk pemilik usaha.

### Tujuan Sistem
- Memudahkan customer melakukan booking kendaraan secara online (dengan atau tanpa akun)
- Membantu admin mengelola operasional harian secara efisien
- Memberikan owner visibilitas penuh terhadap performa bisnis
- Mengotomatiskan pembuatan kontrak rental dan kalkulasi denda keterlambatan

### Pengguna Sistem
| Aktor | Deskripsi |
|---|---|
| **Owner** | Pemilik rental, akses penuh termasuk laporan keuangan & pengaturan sistem |
| **Admin / Staff** | Pengelola operasional harian |
| **Customer (Login)** | Pelanggan terdaftar dengan akun |
| **Guest** | Pelanggan yang booking tanpa membuat akun |

---

## 2. Tech Stack

| Layer | Teknologi | Keterangan |
|---|---|---|
| Framework Backend | **Laravel 12** | Monolith |
| Frontend | **Vue.js** | Diintegrasikan via Inertia.js |
| Arsitektur Backend | **Service Repository Pattern** | Pemisahan business logic & data access |
| Arsitektur Frontend | **Feature-Based Component Architecture** | Komponen diorganisir per fitur |
| UI Component Library | **PrimeVue** | Komponen siap pakai |
| UI Style | **Neo Brutalism** | Desain bold, kontras tinggi |
| Animasi | **Motion.js** | Animasi UI & micro-interaction |
| Real-time | **Laravel Reverb** | WebSocket untuk notifikasi real-time |
| Autentikasi | **Laravel Sanctum** | Session-based + token support |
| Role & Permission | **Spatie Laravel-Permission** | Role & permission berbasis tabel pivot |
| Database | **MySQL** | |
| PDF Export | **barryvdh/laravel-dompdf** | Generate kontrak ke PDF |
| File Storage | **Laravel Local Storage** | `storage/app/public` |
| Locale | **Indonesia** | Format DD/MM/YYYY, Rupiah (Rp), Timezone Asia/Jakarta (WIB) |

---

## 3. Roles & Permissions

### Daftar Role
Dikelola menggunakan **Spatie Laravel-Permission** dengan single tabel `users`.

| Role | Slug | Keterangan |
|---|---|---|
| Owner | `owner` | Pemilik sistem, tidak bisa dihapus siapapun |
| Admin | `admin` | Staff operasional |
| Customer | `customer` | Pelanggan terdaftar |

### Matrix Akses

| Fitur | Owner | Admin | Customer |
|---|---|---|---|
| Dashboard Finansial (revenue, grafik) | ✅ | ❌ | ❌ |
| Dashboard Operasional | ✅ | ✅ | ❌ |
| Kelola Kendaraan (CRUD) | ✅ | ✅ | ❌ |
| Kelola Booking | ✅ | ✅ | ❌ |
| Buat Booking Walk-in (untuk customer) | ✅ | ✅ | ❌ |
| Kelola Kontrak Rental | ✅ | ✅ | ❌ |
| Upload Dokumen & Foto Kontrak | ✅ | ✅ | ❌ |
| Kelola Customer | ✅ | ✅ | ❌ |
| Kelola Staff | ✅ | ❌ | ❌ |
| Lihat Aktivitas Staff | ✅ | ❌ | ❌ |
| Non-aktifkan Staff | ✅ | ❌ | ❌ |
| Pengaturan Sistem | ✅ | ❌ | ❌ |
| Export Kontrak PDF | ✅ | ✅ | ❌ |
| Riwayat Booking Sendiri | — | — | ✅ |
| Detail Kontrak Sendiri | — | — | ✅ |
| Edit Profil & Foto | ✅ | ✅ | ✅ |

> **Catatan:** Owner tidak dapat dihapus oleh siapapun, termasuk oleh Owner lain.

---

## 4. Desain Database

### 4.1 Tabel `users`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `name` | VARCHAR(255) | NOT NULL | Nama lengkap |
| `email` | VARCHAR(255) | UNIQUE, NOT NULL | |
| `password` | VARCHAR(255) | NOT NULL | Bcrypt hashed |
| `phone` | VARCHAR(20) | NULLABLE | Nomor telepon |
| `address` | TEXT | NULLABLE | Alamat lengkap |
| `nik` | VARCHAR(20) | NULLABLE | NIK KTP |
| `birth_date` | DATE | NULLABLE | Tanggal lahir |
| `gender` | ENUM(`male`,`female`) | NULLABLE | Jenis kelamin |
| `profile_photo` | VARCHAR(255) | NULLABLE | Path foto profil |
| `joined_at` | TIMESTAMP | NULLABLE | Tanggal bergabung |
| `is_active` | BOOLEAN | DEFAULT TRUE | Untuk non-aktifkan staff |
| `email_verified_at` | TIMESTAMP | NULLABLE | |
| `deleted_at` | TIMESTAMP | NULLABLE | Soft delete |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

> Role dikelola via Spatie: tabel `roles`, `model_has_roles`, `permissions`, `model_has_permissions`, `role_has_permissions`.

---

### 4.2 Tabel `vehicles`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `brand` | VARCHAR(100) | NOT NULL | Merek (Toyota, Honda, dll) |
| `model` | VARCHAR(100) | NOT NULL | Model (Avanza, Brio, dll) |
| `year` | SMALLINT | NOT NULL | Tahun pembuatan |
| `license_plate` | VARCHAR(20) | UNIQUE, NOT NULL | Nomor polisi |
| `color` | VARCHAR(50) | NOT NULL | Warna kendaraan |
| `transmission` | ENUM(`manual`,`automatic`) | NOT NULL | Jenis transmisi |
| `seat_capacity` | TINYINT | NOT NULL | Kapasitas kursi |
| `fuel_type` | ENUM(`gasoline`,`diesel`,`electric`,`hybrid`) | NOT NULL | Jenis bahan bakar |
| `luggage_capacity` | INT | NULLABLE | Kapasitas bagasi (liter) |
| `vin` | VARCHAR(50) | NULLABLE | Nomor rangka (Vehicle Identification Number) |
| `engine_number` | VARCHAR(50) | NULLABLE | Nomor mesin |
| `stnk_number` | VARCHAR(50) | NULLABLE | Nomor STNK |
| `stnk_expired_date` | DATE | NULLABLE | Tanggal pajak/STNK habis |
| `price_per_day` | DECIMAL(12,2) | NOT NULL | Harga sewa per hari (Rp) |
| `status` | ENUM(`available`,`rented`,`maintenance`) | DEFAULT `available` | Status kendaraan |
| `description` | TEXT | NULLABLE | Deskripsi kendaraan |
| `deleted_at` | TIMESTAMP | NULLABLE | Soft delete |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

---

### 4.3 Tabel `vehicle_photos`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `vehicle_id` | BIGINT | FK → `vehicles.id` | |
| `photo_path` | VARCHAR(255) | NOT NULL | Path file foto |
| `order` | TINYINT | DEFAULT 0 | Urutan tampil foto |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

> **Batas:** Maksimal **5 foto** per kendaraan.

---

### 4.4 Tabel `bookings`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `booking_number` | VARCHAR(20) | UNIQUE, NOT NULL | Format: `BK-YYYY-NNN` |
| `vehicle_id` | BIGINT | FK → `vehicles.id` | |
| `user_id` | BIGINT | FK → `users.id`, NULLABLE | NULL jika guest |
| `customer_name` | VARCHAR(255) | NOT NULL | Nama customer (snapshot) |
| `customer_phone` | VARCHAR(20) | NOT NULL | |
| `customer_email` | VARCHAR(255) | NULLABLE | |
| `customer_nik` | VARCHAR(20) | NULLABLE | NIK customer |
| `customer_address` | TEXT | NULLABLE | |
| `start_date` | DATE | NOT NULL | Tanggal mulai sewa |
| `end_date` | DATE | NOT NULL | Tanggal selesai sewa |
| `total_days` | INT | NOT NULL | Jumlah hari sewa |
| `price_per_day` | DECIMAL(12,2) | NOT NULL | Snapshot harga saat booking |
| `total_price` | DECIMAL(12,2) | NOT NULL | Total biaya sewa |
| `status` | ENUM(`confirmed`,`active`,`completed`,`cancelled`) | DEFAULT `confirmed` | |
| `notes` | TEXT | NULLABLE | Catatan tambahan |
| `booked_by_admin` | BOOLEAN | DEFAULT FALSE | TRUE jika dibuat admin (walk-in) |
| `admin_id` | BIGINT | FK → `users.id`, NULLABLE | Admin yang membuat (walk-in) |
| `deleted_at` | TIMESTAMP | NULLABLE | Soft delete |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

> **Logika:** Saat booking dibuat, status kendaraan otomatis berubah `available` → `rented`. Kontrak rental otomatis terbit.

---

### 4.5 Tabel `rental_contracts`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `contract_number` | VARCHAR(20) | UNIQUE, NOT NULL | Format: `KTR-YYYY-NNN` |
| `booking_id` | BIGINT | FK → `bookings.id`, UNIQUE | 1 booking = 1 kontrak |
| `status` | ENUM(`pending`,`confirmed`,`returned`,`closed`) | DEFAULT `pending` | |
| `agreed_return_date` | DATE | NOT NULL | Tanggal kembali disepakati |
| `actual_return_date` | DATE | NULLABLE | Tanggal aktual unit dikembalikan |
| `late_days` | INT | DEFAULT 0 | Jumlah hari terlambat |
| `late_fee_per_day` | DECIMAL(12,2) | NOT NULL | Snapshot tarif denda saat kontrak dibuat |
| `total_late_fee` | DECIMAL(12,2) | DEFAULT 0 | Total denda keterlambatan |
| `signed_at` | TIMESTAMP | NULLABLE | Waktu kontrak ditandatangani |
| `closed_at` | TIMESTAMP | NULLABLE | Waktu kontrak ditutup |
| `deleted_at` | TIMESTAMP | NULLABLE | Soft delete |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

---

### 4.6 Tabel `contract_documents`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `contract_id` | BIGINT | FK → `rental_contracts.id` | |
| `document_type` | ENUM(`guarantee_doc`,`pre_handover_photo`,`post_return_photo`) | NOT NULL | Jenis dokumen |
| `file_path` | VARCHAR(255) | NOT NULL | Path file di storage |
| `file_name` | VARCHAR(255) | NOT NULL | Nama file asli |
| `uploaded_by` | BIGINT | FK → `users.id` | Admin yang mengupload |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

> **Batas upload:**
> - `pre_handover_photo`: Maks **10 foto**
> - `post_return_photo`: Maks **10 foto**
> - `guarantee_doc`: Tidak dibatasi

---

### 4.7 Tabel `settings`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | BIGINT | PK, Auto Increment | |
| `key` | VARCHAR(100) | UNIQUE, NOT NULL | Kunci pengaturan |
| `value` | TEXT | NULLABLE | Nilai pengaturan |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

**Default Keys:**

| Key | Nilai Default | Keterangan |
|---|---|---|
| `rental_name` | `Maju Jaya Rental` | Nama rental (kop kontrak) |
| `rental_logo` | `null` | Path logo (kop kontrak) |
| `rental_address` | `null` | Alamat rental |
| `rental_phone` | `null` | Telepon rental |
| `late_fee_per_day` | `0` | Tarif denda per hari (Rp) |

---

### 4.8 Tabel `notifications`
Menggunakan struktur bawaan Laravel Database Notifications.

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | UUID | PK | |
| `type` | VARCHAR(255) | NOT NULL | Class notification |
| `notifiable_type` | VARCHAR(255) | NOT NULL | Morphable type |
| `notifiable_id` | BIGINT | NOT NULL | Morphable ID |
| `data` | JSON | NOT NULL | Payload notifikasi |
| `read_at` | TIMESTAMP | NULLABLE | Waktu dibaca |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

> Hard delete diperbolehkan untuk notifikasi.

---

## 5. Alur Status

### 5.1 Status Booking

```
SUBMIT BOOKING (customer/guest/admin walk-in)
        |
        v (otomatis jika kendaraan = available)
   [confirmed] <-- Kontrak Rental otomatis terbit
        |
        v (admin aktifkan / unit diserahkan)
    [active]
        |
        v (unit dikembalikan)
   [completed]

  [cancelled] <-- Bisa dari confirmed atau active
```

### 5.2 Status Kontrak Rental

```
[Booking = confirmed]
        |
        v (kontrak terbit otomatis)
    [pending]
        |
        v (admin upload dokumen jaminan + foto pre-handover)
  [confirmed]
        |
        v (unit dikembalikan, admin upload foto post-return)
  [returned]
        |
        v (denda dihitung, kontrak diselesaikan)
   [closed]
```

### 5.3 Kalkulasi Denda

```
late_days      = MAX(0, actual_return_date - agreed_return_date)
total_late_fee = late_days x late_fee_per_day
```

> `late_fee_per_day` diambil dari snapshot settings saat kontrak pertama kali dibuat.
> Perubahan tarif denda tidak berlaku retroaktif terhadap kontrak yang sudah berjalan.

---

## 6. Fitur Sistem

### 6.1 Landing Page (Public)

| Kode | Fitur | Keterangan |
|---|---|---|
| LP-01 | Daftar Kendaraan | List kendaraan `available`, bisa difilter |
| LP-02 | Detail Kendaraan | Foto carousel, spesifikasi lengkap, harga/hari |
| LP-03 | Simulasi Harga | Pilih kendaraan + tanggal → total sewa + simulasi denda N hari |
| LP-04 | Form Booking | Mode login atau mode guest |

### 6.2 Autentikasi Customer

| Kode | Fitur | Keterangan |
|---|---|---|
| AU-01 | Register | Daftar akun baru |
| AU-02 | Login | Login dengan email & password |
| AU-03 | Logout | Hapus session Sanctum |
| AU-04 | Verifikasi Email | Kirim email verifikasi saat register |

### 6.3 Portal Customer (Login)

| Kode | Fitur | Keterangan |
|---|---|---|
| CU-01 | Riwayat Booking | List semua booking milik customer |
| CU-02 | Detail Booking | Status, detail kendaraan, tanggal |
| CU-03 | Detail Kontrak | Lihat kontrak terkait booking |
| CU-04 | Edit Profil | Update data diri & foto profil |

### 6.4 Admin — Kelola Kendaraan

| Kode | Fitur | Keterangan |
|---|---|---|
| VH-01 | List Kendaraan | Tabel + filter |
| VH-02 | Tambah Kendaraan | Form + upload maks 5 foto |
| VH-03 | Edit Kendaraan | Update data & foto |
| VH-04 | Hapus Kendaraan | Soft delete |
| VH-05 | Detail Kendaraan | Semua atribut + galeri |
| VH-06 | Ubah Status | Toggle `available` / `maintenance` |

### 6.5 Admin — Kelola Booking

| Kode | Fitur | Keterangan |
|---|---|---|
| BK-01 | List Booking | Tabel + filter status, tanggal, kendaraan |
| BK-02 | Detail Booking | Semua detail + riwayat status |
| BK-03 | Buat Booking Walk-in | Admin input booking untuk customer langsung |
| BK-04 | Ubah Status Booking | Transisi status sesuai alur |
| BK-05 | Cancel Booking | Soft cancel + catatan alasan |

### 6.6 Admin — Kelola Kontrak Rental

| Kode | Fitur | Keterangan |
|---|---|---|
| KT-01 | List Kontrak | Tabel + filter status |
| KT-02 | Detail Kontrak | Info kontrak, dokumen, foto |
| KT-03 | Upload Dokumen Jaminan | Upload file administrasi/agunan |
| KT-04 | Upload Foto Pre-Handover | Maks 10 foto kondisi unit sebelum diserahkan |
| KT-05 | Upload Foto Post-Return | Maks 10 foto kondisi unit setelah dikembalikan |
| KT-06 | Catat Tanggal Pengembalian | Input `actual_return_date`, denda dihitung otomatis |
| KT-07 | Tutup Kontrak | Ubah status → `closed` |
| KT-08 | Export PDF | Cetak/download kontrak sebagai PDF berkop surat |

### 6.7 Admin — Kelola Customer

| Kode | Fitur | Keterangan |
|---|---|---|
| CS-01 | List Customer | Semua customer (login & guest) |
| CS-02 | Detail Customer | Profil + riwayat booking |
| CS-03 | Edit Customer | Update data |
| CS-04 | Hapus Customer | Soft delete |

### 6.8 Owner — Kelola Staff

| Kode | Fitur | Keterangan |
|---|---|---|
| SF-01 | List Staff | Semua admin/staff |
| SF-02 | Tambah Staff | Buat akun admin baru |
| SF-03 | Edit Staff | Update data staff |
| SF-04 | Non-aktifkan Staff | Toggle `is_active` |
| SF-05 | Lihat Aktivitas Staff | Log aktivitas staff |
| SF-06 | Hapus Staff | Soft delete (hanya jika non-aktif) |

### 6.9 Dashboard Owner

| Kode | Widget | Keterangan |
|---|---|---|
| DO-01 | Total Pendapatan | Akumulasi `total_price` dari booking `completed` |
| DO-02 | Booking Aktif | Jumlah booking berstatus `active` |
| DO-03 | Kendaraan Berjalan | Jumlah kendaraan berstatus `rented` |
| DO-04 | Grafik Pendapatan Bulanan | Chart pendapatan 12 bulan terakhir |
| DO-05 | Kendaraan Tersibuk | Ranking kendaraan by frekuensi booking |
| DO-06 | Ringkasan Denda | Total denda yang diterima |

### 6.10 Dashboard Admin

| Kode | Widget | Keterangan |
|---|---|---|
| DA-01 | Booking Hari Ini | Booking dibuat atau aktif hari ini |
| DA-02 | Kontrak Berjalan | Kontrak berstatus `active` / `confirmed` |
| DA-03 | Kendaraan Tersedia | Jumlah kendaraan `available` |
| DA-04 | Alert Unit Terlambat | Booking melewati `end_date` dan belum `completed` |

### 6.11 Pengaturan Sistem (Owner Only)

| Kode | Fitur | Keterangan |
|---|---|---|
| ST-01 | Nama Rental | Tampil di kop kontrak PDF |
| ST-02 | Logo Rental | Upload logo untuk kop kontrak PDF |
| ST-03 | Alamat Rental | Tampil di kop kontrak PDF |
| ST-04 | Telepon Rental | Tampil di kop kontrak PDF |
| ST-05 | Tarif Denda | Tarif denda keterlambatan per hari (Rp) |

---

## 7. Sistem Notifikasi

### Channel

| Channel | Teknologi |
|---|---|
| In-App | Laravel Reverb (WebSocket) — bell icon |
| Email | Laravel Mail (SMTP) |

### Event Notifikasi

| Event | In-App | Email | Penerima |
|---|---|---|---|
| Booking baru | ✅ | ✅ | Admin & Owner (in-app), Customer/Guest (email) |
| Booking confirmed | ✅ | ✅ | Admin (in-app), Customer (email) |
| Booking cancelled | ✅ | ✅ | Admin (in-app), Customer (email) |
| Kontrak terbit | ✅ | ❌ | Admin & Owner |
| Unit terlambat kembali | ✅ | ✅ | Admin & Owner (in-app), Customer (email) |
| Kontrak closed | ✅ | ✅ | Admin (in-app), Customer (email) |
| Staff baru dibuat | ❌ | ✅ | Staff bersangkutan (welcome email + credentials) |

---

## 8. Kontrak Rental & PDF

### Konten PDF Kontrak
Dibuat menggunakan **barryvdh/laravel-dompdf**. Kop surat mengambil data dari tabel `settings`.

```
+----------------------------------------------------------+
|  [LOGO]    MAJU JAYA RENTAL                              |
|            Jl. Alamat Rental...   Telp: 08xx-xxxx        |
+----------------------------------------------------------+
|           KONTRAK PERJANJIAN SEWA KENDARAAN              |
|           No. KTR-2025-001                               |
+----------------------------------------------------------+
|  DATA PENYEWA                                            |
|  Nama     : ...   NIK : ...                              |
|  Telepon  : ...   Alamat: ...                            |
+----------------------------------------------------------+
|  DATA KENDARAAN                                          |
|  Merek/Model : ...   Tahun : ...                         |
|  Nopol       : ...   Warna : ...                         |
+----------------------------------------------------------+
|  PERIODE SEWA                                            |
|  Mulai   : DD/MM/YYYY                                    |
|  Selesai : DD/MM/YYYY   (X hari)                         |
+----------------------------------------------------------+
|  BIAYA                                                   |
|  Harga/hari : Rp xxx.xxx  x X hari = Rp xxx.xxx          |
|  Denda/hari : Rp xxx.xxx (jika terlambat)                |
+----------------------------------------------------------+
|  TANDA TANGAN                                            |
|  Penyewa              Pihak Rental                       |
|  (.................)(...................)                 |
+----------------------------------------------------------+
```

---

## 9. Struktur Feature Modules

### Backend (Laravel — Service Repository Pattern)

```
app/
├── Http/Controllers/
│   ├── Auth/
│   ├── Vehicle/
│   ├── Booking/
│   ├── Contract/
│   ├── Customer/
│   ├── Staff/
│   ├── Dashboard/
│   ├── Notification/
│   └── Setting/
├── Services/
│   ├── VehicleService.php
│   ├── BookingService.php
│   ├── ContractService.php
│   ├── DendaService.php
│   ├── NotificationService.php
│   ├── PdfService.php
│   └── SettingService.php
├── Repositories/
│   ├── VehicleRepository.php
│   ├── BookingRepository.php
│   ├── ContractRepository.php
│   └── UserRepository.php
├── Models/
│   ├── User.php
│   ├── Vehicle.php
│   ├── VehiclePhoto.php
│   ├── Booking.php
│   ├── RentalContract.php
│   ├── ContractDocument.php
│   └── Setting.php
├── Notifications/
│   ├── NewBookingNotification.php
│   ├── BookingConfirmedNotification.php
│   ├── UnitOverdueNotification.php
│   └── ContractClosedNotification.php
└── Policies/
    ├── VehiclePolicy.php
    ├── BookingPolicy.php
    └── ContractPolicy.php
```

### Frontend (Vue.js — Feature-Based)

```
resources/js/
├── features/
│   ├── auth/
│   │   ├── pages/         -> Login.vue, Register.vue
│   │   └── components/    -> LoginForm.vue, RegisterForm.vue
│   ├── landing/
│   │   ├── pages/         -> Home.vue
│   │   └── components/    -> VehicleCard.vue, SimulasiHarga.vue, BookingForm.vue
│   ├── dashboard/
│   │   ├── pages/         -> OwnerDashboard.vue, AdminDashboard.vue
│   │   └── components/    -> RevenueChart.vue, StatCard.vue, AlertOverdue.vue
│   ├── vehicles/
│   │   ├── pages/         -> VehicleList.vue, VehicleDetail.vue, VehicleForm.vue
│   │   └── components/    -> VehiclePhotoUpload.vue, VehicleStatusBadge.vue
│   ├── bookings/
│   │   ├── pages/         -> BookingList.vue, BookingDetail.vue, BookingForm.vue
│   │   └── components/    -> BookingStatusBadge.vue, BookingTimeline.vue
│   ├── contracts/
│   │   ├── pages/         -> ContractList.vue, ContractDetail.vue
│   │   └── components/    -> DocumentUpload.vue, PhotoUpload.vue, ContractPdfButton.vue
│   ├── customers/
│   │   ├── pages/         -> CustomerList.vue, CustomerDetail.vue
│   │   └── components/    -> CustomerCard.vue
│   ├── staff/
│   │   ├── pages/         -> StaffList.vue, StaffDetail.vue, StaffForm.vue
│   │   └── components/    -> StaffActivityLog.vue
│   ├── settings/
│   │   └── pages/         -> Settings.vue
│   └── notifications/
│       └── components/    -> NotificationBell.vue, NotificationDropdown.vue
├── shared/
│   ├── components/        -> DataTable, Modal, ConfirmDialog, dll
│   ├── composables/       -> useAuth, useNotification, useFormatRupiah, dll
│   └── layouts/           -> AdminLayout.vue, GuestLayout.vue, CustomerLayout.vue
└── app.js
```

---

## 10. Pengaturan Sistem

Disimpan di tabel `settings` (key-value). Hanya dapat diubah oleh **Owner**.

| Key | Tipe | Default | Keterangan |
|---|---|---|---|
| `rental_name` | String | `Maju Jaya Rental` | Tampil di kop PDF |
| `rental_logo` | String (path) | `null` | Logo di kop PDF |
| `rental_address` | String | `null` | Alamat di kop PDF |
| `rental_phone` | String | `null` | Telepon di kop PDF |
| `late_fee_per_day` | Integer | `0` | Tarif denda per hari (Rp) |

---

## 11. Keputusan Teknis

| # | Topik | Keputusan |
|---|---|---|
| T-01 | Booking approval | Otomatis `confirmed` jika kendaraan `available` |
| T-02 | Guest mode | Diizinkan; `user_id = null` di tabel `bookings` |
| T-03 | Guest tracking | Tidak ada mekanisme tracking untuk guest |
| T-04 | Payment gateway | Tidak ada — transaksi keuangan di luar sistem |
| T-05 | Soft delete | `users`, `vehicles`, `bookings`, `rental_contracts` |
| T-06 | Hard delete | Hanya `notifications` |
| T-07 | Foto kendaraan | Maks 5 foto per kendaraan |
| T-08 | Foto pre-handover | Maks 10 foto per kontrak |
| T-09 | Foto post-return | Maks 10 foto per kontrak |
| T-10 | Nomor booking | Format: `BK-YYYY-NNN` (contoh: `BK-2025-001`) |
| T-11 | Nomor kontrak | Format: `KTR-YYYY-NNN` (contoh: `KTR-2025-001`) |
| T-12 | Snapshot harga | `price_per_day` disimpan ke `bookings` saat booking dibuat |
| T-13 | Snapshot denda | `late_fee_per_day` disimpan ke `rental_contracts` saat kontrak terbit |
| T-14 | Retroaktif denda | Perubahan tarif denda tidak berlaku pada kontrak yang sudah berjalan |
| T-15 | Owner protection | Owner tidak dapat dihapus siapapun |
| T-16 | Admin walk-in | Admin dapat membuat booking untuk customer datang langsung |
| T-17 | Kontrak otomatis | Kontrak terbit otomatis saat booking `confirmed` |
| T-18 | Locale | DD/MM/YYYY, Rupiah (Rp), Timezone WIB (Asia/Jakarta) |

---

*Dokumen ini merupakan acuan utama untuk tahap implementasi. Setiap perubahan requirement harus diperbarui di dokumen ini.*
