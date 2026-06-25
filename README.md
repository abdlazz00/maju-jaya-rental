# Maju Jaya Rental — Sistem Manajemen Rental Mobil

Maju Jaya Rental adalah aplikasi manajemen rental mobil berbasis web monolitik premium yang dirancang menggunakan desain estetika **Neo Brutalism** yang unik dan mencolok. Aplikasi ini dikembangkan untuk memudahkan pengelolaan kendaraan, pemesanan, pembuatan kontrak rental secara otomatis dengan fitur unggah dokumen jaminan, pengelolaan staff, serta visualisasi dashboard pendapatan dan status operasional kendaraan.

---

## 🚀 Teknologi yang Digunakan

### Backend (Laravel 12)
*   **Framework:** Laravel 12.x
*   **Database:** PostgreSQL (produksi & pengembangan)
*   **WebSocket:** Laravel Reverb (untuk notifikasi real-time)
*   **PDF Generator:** barryvdh/laravel-dompdf (untuk ekspor dokumen kontrak sewa)
*   **Authorization:** Spatie Laravel-Permission v8 (mengelola hak akses Owner, Admin, dan Customer)
*   **Testing:** Pest PHP v3 + Pest Laravel Plugin

### Frontend (Vue.js 3 & Inertia.js)
*   **Architecture:** Inertia.js (monolith coupling)
*   **Framework:** Vue.js 3 (Composition API)
*   **UI Components:** PrimeVue v4 + `@primeuix/themes` (Aura theme preset)
*   **CSS Styling:** Vanilla CSS + Tailwind CSS v4 (layout & utilities)
*   **Animations:** `@vueuse/motion` (untuk animasi micro-interactions dan page transitions)
*   **Icons:** PrimeIcons

---

## ✨ Fitur-Fitur Utama

1.  **Sistem Booking Flow Dinamis:**
    *   Landing page interaktif untuk guest maupun customer terdaftar.
    *   Simulasi harga rental & kalkulator denda keterlambatan secara transparan sebelum booking dibuat.
2.  **Manajemen Kendaraan (CRUD & Foto):**
    *   Spesifikasi kendaraan lengkap (nomor STNK, nomor mesin, nomor rangka, tipe transmisi, tipe bahan bakar, harga sewa per hari, dll.).
    *   Mendukung galeri foto kendaraan hingga maksimal 5 foto per mobil.
3.  **Manajemen Kontrak Otomatis:**
    *   Kontrak rental otomatis diterbitkan saat booking dikonfirmasi.
    *   Pengunggahan dokumen jaminan (KTP/KK) dan foto unit sebelum diserahkan (*pre-handover*, maksimal 10 foto) serta setelah dikembalikan (*post-return*, maksimal 10 foto).
    *   Ekspor kontrak rental langsung ke format PDF resmi lengkap dengan kop surat nama rental.
4.  **Dashboard Analytics (Owner & Admin):**
    *   Dashboard Owner: Statistik pendapatan, grafik perkembangan pendapatan bulanan, status pemanfaatan armada mobil.
    *   Dashboard Admin: Informasi booking hari ini, kontrak aktif berjalan, unit yang terlambat dikembalikan (*overdue alert*).
5.  **Manajemen Staff & Customer:**
    *   Pengelolaan karyawan (hanya oleh Owner) dilengkapi dengan pencatatan log aktivitas admin/staff.
    *   Pengelolaan customer login maupun guest.
6.  **Pengaturan Sistem Terpusat:**
    *   Pengaturan denda keterlambatan flat per hari (default: Rp 50.000,00).
    *   Pengaturan nama rental, nomor telepon, alamat, dan logo kop surat kontrak sewa.

---

## 🛠️ Persyaratan Sistem (System Requirements)

Sebelum menjalankan proyek ini, pastikan mesin Anda telah terpasang:
*   PHP >= 8.2 (dengan ekstensi `pdo_pgsql`, `sqlite3`, `pdo_sqlite` untuk testing)
*   Composer >= 2.x
*   Node.js >= 20.x & NPM
*   PostgreSQL Database Server

---

## 📦 Panduan Instalasi & Konfigurasi

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini secara lokal:

### 1. Clone Repositori
```bash
git clone https://github.com/abdlazz00/maju-jaya-rental.git
cd maju-jaya-rental
```

### 2. Install Dependensi PHP (Composer)
```bash
composer install
```

### 3. Install Dependensi JavaScript (NPM)
```bash
npm install
```

### 4. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat dan sesuaikan konfigurasi database PostgreSQL Anda:
```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database_anda
DB_USERNAME=username_postgres_anda
DB_PASSWORD=password_postgres_anda
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Create Storage Symlink
Buat tautan simbolis ke folder upload file:
```bash
php artisan storage:link
```

### 7. Jalankan Migrasi & Seeding Database
Lakukan migrasi tabel database sekaligus memuat data awal (Roles, Akun Owner, dan default Settings):
```bash
php artisan migrate --seed
```
*   **Default Owner Account:**
    *   **Email:** `owner@majujayarental.com`
    *   **Password:** `password`

### 8. Jalankan WebSocket Server (Reverb)
*(Opsional - Jalankan ini jika ingin mengaktifkan notifikasi real-time)*
```bash
php artisan reverb:start
```

### 9. Jalankan Development Server
Jalankan dev server secara konkuren (menjalankan server Laravel PHP dan compiler Vite JS secara bersamaan):
```bash
npm run dev
```
Aplikasi kini dapat diakses melalui browser Anda di URL: **`http://localhost:8000`**.

---

## 🧪 Menjalankan Pengujian (Testing)

Proyek ini dilengkapi dengan 24 feature & unit tests menggunakan **Pest PHP** untuk menjamin kestabilan modul autentikasi, model relasi, dan middleware pengaman peran.

Jalankan perintah berikut untuk mengeksekusi semua pengujian:
```bash
php artisan test
```

---

## 🗂️ Struktur Folder Fitur (Feature-Based Structure)

Aplikasi ini menggunakan pengelompokkan folder berbasis modul fitur (*feature-based*), baik di sisi Backend maupun Frontend, untuk skalabilitas kode yang lebih rapi:
*   `app/Http/Controllers/Auth/` — Logika autentikasi.
*   `resources/js/features/` — Berisi modul tampilan frontend:
    *   `auth/` — Halaman Login & Register.
    *   `landing/` — Halaman Landing Page publik.
    *   `dashboard/` — Halaman Dashboard (Owner, Admin, Customer).
    *   `vehicles/`, `bookings/`, `contracts/`, `customers/`, `staff/`, `settings/` — Struktur siap pakai untuk sprint berikutnya.
*   `resources/js/shared/` — Layout, komponen, dan utility global.

---

## 📝 Lisensi
Proyek ini dilisensikan di bawah [MIT License](LICENSE).
