# Deploy — Maju Jaya Rental

Monolitik Laravel 12 + Vue 3 Inertia. DB prod/dev MySQL 8, test SQLite :memory:.

## 1. Stack & Versi (cek langsung)

| Layer | Detail | Sumber |
|---|---|---|
| PHP | ^8.2 (Container runs 8.3) | composer.json, Dockerfile |
| Laravel | ^12.0 | composer.json |
| DB prod/dev | MySQL 8.0 | config/database.php, .env.example, docker-compose.yml |
| DB test | sqlite :memory: | phpunit.xml |
| Node | >=20, npm | README, package.json, Dockerfile |
| Vite | ^6.0.11 + @tailwindcss/vite ^4 + laravel-vite-plugin ^1.2 | vite.config.js |
| CSS | Tailwind ^4 | vite.config.js |
| Frontend | Vue ^3.5 + @inertiajs/vue3 ^3.4 + PrimeVue ^4.5 + @vueuse/motion | package.json |
| Realtime | laravel/reverb ^1.10 (WebSocket) | composer.json |
| PDF | barryvdh/laravel-dompdf ^3.1 | composer.json |
| Auth/RBAC | spatie/laravel-permission ^8.0 (owner/admin/customer) | composer.json |
| Test | pest ^3.8 + pest-plugin-laravel ^3.2 | composer.json |

Docker artefacts tersedia di repo: `Dockerfile`, `docker-compose.yml`, `docker/entrypoint.sh`.

## 2. Dependency & Requirement

PHP ext wajib: pdo_mysql, pdo_sqlite/sqlite3 (test), mbstring, openssl, bcmath, ctype, fileinfo, tokenizer, xml, gd — Laravel 12 default.
Composer >=2, Node >=20.
Database: MySQL 8+. Redis opsional (hanya jika REVERB_SCALING_ENABLED=true atau QUEUE=redis).

### Deploy via Docker (Recommended)

```bash
# 1. Copy env dan sesuaikan
cp .env.example .env

# 2. Start container stack (app + MySQL)
docker compose up -d --build

# 3. Cek logs migrasi & seeding otomatis
docker compose logs -f app
```

## 3. Environment Variables

`.env.example` sudah lengkap untuk run default lokal. Wajib isi sebelum deploy:

```
APP_NAME, APP_ENV, APP_KEY (php artisan key:generate), APP_DEBUG, APP_TIMEZONE=Asia/Jakarta, APP_URL
DB_CONNECTION=mysql, DB_HOST=mysql (dalam Docker; 127.0.0.1 hanya untuk bare metal), DB_PORT=3306, DB_DATABASE, DB_USERNAME, DB_PASSWORD
DB_EXTERNAL_PORT (port host untuk akses MySQL dari luar container, default 3306)
MYSQL_ROOT_PASSWORD, MYSQL_DATABASE, MYSQL_USER, MYSQL_PASSWORD (kredensial init service mysql di docker-compose.yml; default fallback ke DB_*)
SESSION_DRIVER=database, SESSION_LIFETIME, FILESYSTEM_DISK=public, QUEUE_CONNECTION=database, CACHE_STORE=database, BROADCAST_CONNECTION=reverb
MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_FROM_ADDRESS
REVERB_APP_ID, REVERB_APP_KEY, REVERB_APP_SECRET, REVERB_HOST, REVERB_PORT, REVERB_SCHEME
VITE_APP_NAME, VITE_REVERB_APP_KEY/HOST/PORT/SCHEME (diisi otomatis dari REVERB_*)
LOG_CHANNEL, LOG_LEVEL
```

`grep env(` di config/ = ~60 keys, tapi sebagian besar punya default di config/*.php (contoh CACHE_PREFIX, DB_CACHE_*, REDIS_*, SQS_*, PUSHER_*, AWS_*). Tidak perlu diisi kecuali pakai layanan tersebut. `app/` tidak pakai `env()` langsung — semua via config() (audit `grep -R env\\( app/` = 0).

`.env.example` saat ini: 57 vars (`grep -E "^[A-Z_]+=" .env.example | wc -l` = 57), sudah cover flow utama termasuk MYSQL_* dan DB_EXTERNAL_PORT untuk compose.

## 4. Cara Run / Build

### Lokal (dev)

```bash
cp .env.example .env
# edit APP_URL; DB_HOST=mysql sudah default untuk Docker (127.0.0.1 hanya untuk bare metal tanpa compose)
composer install
npm install
php artisan key:generate
php artisan storage:link
php artisan migrate --seed   # atau migrate:fresh --seed untuk reset
# seed: RolesSeeder, OwnerSeeder (owner@majujayarental.com / password), SettingsSeeder, DummyDataSeeder
php artisan reverb:start     # opsional, terminal terpisah — notifikasi realtime
composer run dev             # atau npm run dev + php artisan serve + queue:listen (concurrently)
# npm run dev  -> Vite HMR di :5173, serve di :8000
```

`composer run dev` jalankan: `php artisan serve` + `queue:listen --tries=1` + `npm run dev` via concurrently.

### Prod / Staging

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build     # output public/build/manifest.json (saat ini belum ada di repo, harus build)
cp .env.example .env && nano .env  # APP_ENV=production, APP_DEBUG=false, APP_URL=https://...
php artisan key:generate
php artisan storage:link
php artisan migrate --force          # jangan --seed DummyData di prod; seed hanya RolesSeeder+OwnerSeeder+SettingsSeeder jika butuh
php artisan db:seed --class=RolesSeeder && php artisan db:seed --class=OwnerSeeder && php artisan db:seed --class=SettingsSeeder  # alternatif seed minimal (satu --class per invocation)
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan queue:work --tries=1 &   # atau supervisor/systemd
php artisan reverb:start --host=0.0.0.0 --port=8080 &  # jika pakai realtime
# serve prod via systemd (jangan artisan serve tanpa --no-reload): lihat deploy/maju-jaya-rental.service
# ExecStart harus pakai --no-reload agar PHP_CLI_SERVER_WORKERS dihormati; tanpa itu single-worker + usleep 500ms -> lag acak 500ms
# cron scheduler untuk overdue check (PILIH SALAH SATU; routes/console.php saat ini BELUM wire Schedule::command):
# Opsi A — wire dulu di routes/console.php:
#   use Illuminate\Support\Facades\Schedule;
#   Schedule::command('app:check-overdue')->dailyAt('08:00');
#   lalu cron: * * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1
# Opsi B — tanpa wire (direct, recommended jika belum patch routes/console.php):
#   0 8 * * * cd /path && php artisan app:check-overdue >> /dev/null 2>&1
# Jangan pakai schedule:run sebagai default sebelum Opsi A terpenuhi — akan no-op.
```

Test prod: `php artisan test` (pakai sqlite memory, tidak butuh MySQL).

## 5. Migration & Seeder

15 file di `database/migrations/`:

```
0001_01_01_000000_create_users_table
0001_01_01_000001_create_cache_table
0001_01_01_000002_create_jobs_table
2026_06_25_050203_create_permission_tables (spatie)
2026_06_25_064000_add_profile_fields_to_users_table
2026_06_25_064100_create_vehicles_table
2026_06_25_064200_create_vehicle_photos_table
2026_06_25_064300_create_bookings_table
2026_06_25_064400_create_rental_contracts_table
2026_06_25_064500_create_contract_documents_table
2026_06_25_064600_create_settings_table
2026_06_27_033241_create_notifications_table
2026_06_27_033813_create_activity_logs_table
2026_06_27_083615_add_share_token_to_rental_contracts
2026_06_27_161642_add_payment_columns_to_rental_contracts
```

Seeders (DatabaseSeeder urutan): RolesSeeder → OwnerSeeder → SettingsSeeder → DummyDataSeeder.
`php artisan migrate:status` butuh PHP + koneksi MySQL (config/database.php default mysql). Di CI/testing pakai `DB_CONNECTION=sqlite DB_DATABASE=:memory:` sudah lolos.

Catatan: `late_fee_per_day` di kontrak di-snapshot dari settings saat kontrak dibuat — ganti settings tidak retroaktif.

## 6. Port / Service & Dependency Eksternal

| Service | Port default | Env | Wajib? |
|---|---|---|---|
| php artisan serve | 8000 | APP_URL | ya |
| Vite HMR | 5173 | vite.config.js default | dev saja |
| Reverb WS | 8080 | REVERB_PORT / REVERB_SERVER_PORT | opsional (BROADCAST_CONNECTION=reverb) |
| MySQL | 3306 (host via DB_EXTERNAL_PORT) | DB_PORT / DB_EXTERNAL_PORT | ya (prod/dev) |
| Queue worker | — | QUEUE_CONNECTION=database (tabel jobs) | ya (database driver, tanpa Redis) |
| Storage | — | FILESYSTEM_DISK=public → storage/app/public, symlink public/storage | ya |
| Redis | 6379 | REDIS_* | tidak, hanya jika scaling Reverb atau queue redis |
| Mail | 2525 (log driver default) | MAIL_* | tidak, default log |

Tidak ada dependency eksternal wajib selain MySQL. Reverb scaling butuh Redis.

## 7. Scheduler

`app/Console/Commands/CheckOverdueContracts.php` signature `app:check-overdue` — cek kontrak status `confirmed` lewat `agreed_return_date`, notifikasi ke role owner/admin via `UnitOverdueNotification`.
Belum terdaftar di `routes/console.php` (file hanya `inspire`). Jadi `php artisan schedule:run` tidak trigger otomatis. Deploy harus:
- tambahkan `Schedule::command('app:check-overdue')->dailyAt('08:00')` di routes/console.php, atau
- pasang cron manual `php artisan app:check-overdue`.

## 8. Checklist Sebelum Deploy

- [ ] `.env` terisi: APP_KEY, APP_URL, DB_*, MAIL_FROM, REVERB_* (jika pakai), VITE_REVERB_*
- [ ] `php artisan key:generate` & `php artisan storage:link`
- [ ] DB mysql buat + user + `php artisan migrate --force` (cek `migrate:status` all Ran)
- [ ] Seed minimal `RolesSeeder, OwnerSeeder, SettingsSeeder` — jangan DummyData di prod
- [ ] `npm run build` sukses, `public/build/manifest.json` ada
- [ ] `php artisan config:cache route:cache view:cache` (prod)
- [ ] Queue worker jalan (supervisor/systemd), tabel jobs ada
- [ ] Reverb jalan jika `BROADCAST_CONNECTION=reverb` (port 8080 terbuka, REVERB_HOST benar)
- [ ] Cron untuk `app:check-overdue` (daily)
- [ ] `APP_TIMEZONE=Asia/Jakarta` & DB `timezone=Asia/Jakarta` (sudah default)
- [ ] `APP_DEBUG=false`, `LOG_LEVEL=warning` di prod
- [ ] Test: `php artisan test` hijau (Pest)

## 9. Temuan / Risiko

- `.env.example` sudah memadai — 57 vars cover compose (DB_* + MYSQL_* + DB_EXTERNAL_PORT).
- `public/build` belum ada di repo — wajar, harus build di deploy.
- Scheduler overdue belum wired — mudah terlewat, harus cron/schedule.
- Bare metal/VM: siapkan PHP 8.2+ + ext + MySQL 8 manual jika tidak pakai Docker.

## 10. Migrasi Data ke MySQL (sqlite/pgsql -> mysql)

Migrations repo ini DB-agnostic (tidak ada tipe pgsql-specific) — cara aman pindah data lama ke MySQL: fresh migrate + seed ulang, bukan dump SQL mentah.

```bash
# Opsi A — fresh migrate + seed (recommended, data lama tidak dibawa)
cp .env.example .env   # DB_HOST=mysql, DB_PORT=3306
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=RolesSeeder
docker compose exec app php artisan db:seed --class=OwnerSeeder
docker compose exec app php artisan db:seed --class=SettingsSeeder
# DummyDataSeeder hanya untuk dev, jangan di prod

# Opsi B — bawa data lama (sqlite/pgsql) via CSV per tabel
# 1. Export tiap tabel dari DB lama ke CSV (contoh sqlite):
#    sqlite3 database.sqlite "SELECT * FROM users;" -header -csv > users.csv
#    ulangi untuk vehicles, bookings, rental_contracts, settings, dst.
#    Untuk pgsql: \copy (SELECT * FROM users) TO 'users.csv' CSV HEADER
# 2. Import ke MySQL (urut parent dulu: users, vehicles, bookings, rental_contracts):
#    mysql -h 127.0.0.1 -P ${DB_EXTERNAL_PORT:-3306} -u $DB_USERNAME -p $DB_DATABASE \
#      -e "LOAD DATA LOCAL INFILE 'users.csv' INTO TABLE users FIELDS TERMINATED BY ',' ENCLOSED BY '\"' IGNORE 1 ROWS;"
# 3. Verifikasi row count per tabel sama di kedua sisi sebelum go-live.
# Catatan: `like` di repo case-insensitive di MySQL (utf8mb4_unicode_ci) — hasil search bisa sedikit berbeda vs pgsql `ilike` di edge case unicode.
```

## 11. Docker Production Notes

```bash
# Prod: jangan pakai default .env — set eksplisit
APP_ENV=production APP_DEBUG=false APP_URL=https://...
DB_HOST=mysql DB_PORT=3306 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...
SKIP_MIGRATIONS=false   # entrypoint auto-migrate; set true jika migrasi dikontrol manual/CI
```

- Env prod vs dev: `APP_ENV=production` trigger `config/route/view:cache` di entrypoint; dev skip cache agar fast reload. `APP_DEBUG=false`, `LOG_LEVEL=warning` di prod.
- Reverb di Docker: service `app` hanya jalankan `artisan serve` via CMD. Jalankan Reverb sebagai proses terpisah (container kedua dengan command override atau host terpisah):
  `docker compose run --service-ports app php artisan reverb:start --host=0.0.0.0 --port=8080`
  Pastikan `REVERB_HOST` mengarah ke host yang bisa dijangkau browser, bukan `127.0.0.1` dalam container.
- Queue worker di Docker: QUEUE_CONNECTION=database default; jalankan worker terpisah agar notifikasi/overdue tidak antre di serve:
  `docker compose run app php artisan queue:work --tries=1`
  Atau tambah service `worker` di compose dengan command tersebut untuk prod.
- Scheduler overdue (`app:check-overdue`): cron host tetap diperlukan — container tidak jalankan scheduler sendiri. Lihat section Prod/Staging Opsi A/B.
