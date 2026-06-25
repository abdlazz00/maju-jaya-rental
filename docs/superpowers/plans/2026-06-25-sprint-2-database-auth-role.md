# Sprint 2 (Database, Auth & Role System) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the complete database schema (migrations, models, and seeders), configure role-based routing middleware, and implement customer/user authentication (register, login, logout) with Neo Brutalism styled frontend pages.

**Architecture:** Use Laravel's default session-based web guard authentication (Inertia friendly), Spatie Laravel-Permission for role access control, and clean Eloquent Models with explicit relationships. Frontend pages will utilize Inertia `useForm` and PrimeVue component layouts styled with custom Neo Brutalism utility classes.

**Tech Stack:** Laravel 12, Inertia.js, Vue.js 3, PrimeVue v4, Spatie Laravel-Permission v8, Pest PHP v3

## Global Constraints
- Target database is PostgreSQL (configured in `.env`)
- Locale is Indonesian (Rupiah, Asia/Jakarta)
- All main models must support Soft Deletes (except `contract_documents` and `settings`)
- Styling must strictly adhere to the Neo Brutalism design system (.nb-card, .nb-btn, .nb-input, etc.)
- Use clickable links with `file://` scheme in all final communications

---

### Task 1: Database Migrations

**Files:**
- Create: `database/migrations/2026_06_25_064000_add_profile_fields_to_users_table.php`
- Create: `database/migrations/2026_06_25_064100_create_vehicles_table.php`
- Create: `database/migrations/2026_06_25_064200_create_vehicle_photos_table.php`
- Create: `database/migrations/2026_06_25_064300_create_bookings_table.php`
- Create: `database/migrations/2026_06_25_064400_create_rental_contracts_table.php`
- Create: `database/migrations/2026_06_25_064500_create_contract_documents_table.php`
- Create: `database/migrations/2026_06_25_064600_create_settings_table.php`

- [ ] **Step 1: Write users table modifier migration**
  Create `database/migrations/2026_06_25_064000_add_profile_fields_to_users_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::table('users', function (Blueprint $table) {
              $table->string('phone')->nullable();
              $table->text('address')->nullable();
              $table->string('nik')->unique()->nullable();
              $table->date('birth_date')->nullable();
              $table->string('gender')->nullable(); // male / female
              $table->string('profile_photo')->nullable();
              $table->timestamp('joined_at')->nullable();
              $table->boolean('is_active')->default(true);
              $table->softDeletes();
          });
      }

      public function down(): void {
          Schema::table('users', function (Blueprint $table) {
              $table->dropColumn(['phone', 'address', 'nik', 'birth_date', 'gender', 'profile_photo', 'joined_at', 'is_active']);
              $table->dropSoftDeletes();
          });
      }
  };
  ```

- [ ] **Step 2: Write vehicles migration**
  Create `database/migrations/2026_06_25_064100_create_vehicles_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::create('vehicles', function (Blueprint $table) {
              $table->id();
              $table->string('brand');
              $table->string('model');
              $table->unsignedSmallInteger('year');
              $table->string('license_plate')->unique();
              $table->string('color');
              $table->string('transmission'); // manual / automatic
              $table->unsignedTinyInteger('seat_capacity');
              $table->string('fuel_type'); // gasoline / diesel / electric / hybrid
              $table->integer('luggage_capacity')->nullable();
              $table->string('vin')->nullable();
              $table->string('engine_number')->nullable();
              $table->string('stnk_number')->nullable();
              $table->date('stnk_expired_date')->nullable();
              $table->decimal('price_per_day', 12, 2);
              $table->string('status')->default('available'); // available / rented / maintenance
              $table->text('description')->nullable();
              $table->softDeletes();
              $table->timestamps();
          });
      }

      public function down(): void {
          Schema::dropIfExists('vehicles');
      }
  };
  ```

- [ ] **Step 3: Write vehicle_photos migration**
  Create `database/migrations/2026_06_25_064200_create_vehicle_photos_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::create('vehicle_photos', function (Blueprint $table) {
              $table->id();
              $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
              $table->string('photo_path');
              $table->unsignedTinyInteger('order')->default(0);
              $table->timestamps();
          });
      }

      public function down(): void {
          Schema::dropIfExists('vehicle_photos');
      }
  };
  ```

- [ ] **Step 4: Write bookings migration**
  Create `database/migrations/2026_06_25_064300_create_bookings_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::create('bookings', function (Blueprint $table) {
              $table->id();
              $table->string('booking_number')->unique();
              $table->foreignId('vehicle_id')->constrained('vehicles');
              $table->foreignId('user_id')->nullable()->constrained('users'); // nullable for guest mode
              $table->string('customer_name');
              $table->string('customer_phone');
              $table->string('customer_email')->nullable();
              $table->string('customer_nik')->nullable();
              $table->text('customer_address')->nullable();
              $table->date('start_date');
              $table->date('end_date');
              $table->integer('total_days');
              $table->decimal('price_per_day', 12, 2);
              $table->decimal('total_price', 12, 2);
              $table->string('status')->default('confirmed'); // confirmed / active / completed / cancelled
              $table->text('notes')->nullable();
              $table->boolean('booked_by_admin')->default(false);
              $table->foreignId('admin_id')->nullable()->constrained('users');
              $table->softDeletes();
              $table->timestamps();
          });
      }

      public function down(): void {
          Schema::dropIfExists('bookings');
      }
  };
  ```

- [ ] **Step 5: Write rental_contracts migration**
  Create `database/migrations/2026_06_25_064400_create_rental_contracts_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::create('rental_contracts', function (Blueprint $table) {
              $table->id();
              $table->string('contract_number')->unique();
              $table->foreignId('booking_id')->unique()->constrained('bookings');
              $table->string('status')->default('pending'); // pending / confirmed / returned / closed
              $table->date('agreed_return_date');
              $table->date('actual_return_date')->nullable();
              $table->integer('late_days')->default(0);
              $table->decimal('late_fee_per_day', 12, 2);
              $table->decimal('total_late_fee', 12, 2)->default(0);
              $table->timestamp('signed_at')->nullable();
              $table->timestamp('closed_at')->nullable();
              $table->softDeletes();
              $table->timestamps();
          });
      }

      public function down(): void {
          Schema::dropIfExists('rental_contracts');
      }
  };
  ```

- [ ] **Step 6: Write contract_documents migration**
  Create `database/migrations/2026_06_25_064500_create_contract_documents_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::create('contract_documents', function (Blueprint $table) {
              $table->id();
              $table->foreignId('contract_id')->constrained('rental_contracts')->cascadeOnDelete();
              $table->string('document_type'); // guarantee_doc / pre_handover_photo / post_return_photo
              $table->string('file_path');
              $table->string('file_name');
              $table->foreignId('uploaded_by')->constrained('users');
              $table->timestamps();
          });
      }

      public function down(): void {
          Schema::dropIfExists('contract_documents');
      }
  };
  ```

- [ ] **Step 7: Write settings migration**
  Create `database/migrations/2026_06_25_064600_create_settings_table.php`:
  ```php
  <?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration {
      public function up(): void {
          Schema::create('settings', function (Blueprint $table) {
              $table->id();
              $table->string('key', 100)->unique();
              $table->text('value')->nullable();
              $table->timestamps();
          });
      }

      public function down(): void {
          Schema::dropIfExists('settings');
      }
  };
  ```

- [ ] **Step 8: Run migrations**
  Run command: `php artisan migrate`
  Expected output: Migrations run successfully.

---

### Task 2: Models & Relationships

**Files:**
- Modify: `app/Models/User.php`
- Create: `app/Models/Vehicle.php`
- Create: `app/Models/VehiclePhoto.php`
- Create: `app/Models/Booking.php`
- Create: `app/Models/RentalContract.php`
- Create: `app/Models/ContractDocument.php`
- Create: `app/Models/Setting.php`

- [ ] **Step 1: Modify User model**
  Update `app/Models/User.php` to include new fillable attributes, relations, soft deletes, and Spatie HasRoles trait:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Relations\HasMany;
  use Illuminate\Database\Eloquent\SoftDeletes;
  use Illuminate\Foundation\Auth\User as Authenticatable;
  use Illuminate\Notifications\Notifiable;
  use Spatie\Permission\Traits\HasRoles;

  class User extends Authenticatable
  {
      use HasFactory, Notifiable, HasRoles, SoftDeletes;

      protected $fillable = [
          'name',
          'email',
          'password',
          'phone',
          'address',
          'nik',
          'birth_date',
          'gender',
          'profile_photo',
          'joined_at',
          'is_active',
      ];

      protected $hidden = [
          'password',
          'remember_token',
      ];

      protected $casts = [
          'email_verified_at' => 'datetime',
          'password' => 'hashed',
          'birth_date' => 'date',
          'joined_at' => 'datetime',
          'is_active' => 'boolean',
      ];

      public function bookings(): HasMany
      {
          return $this->hasMany(Booking::class, 'user_id');
      }

      public function managedBookings(): HasMany
      {
          return $this->hasMany(Booking::class, 'admin_id');
      }

      public function uploadedDocuments(): HasMany
      {
          return $this->hasMany(ContractDocument::class, 'uploaded_by');
      }
  }
  ```

- [ ] **Step 2: Create Vehicle model**
  Create `app/Models/Vehicle.php`:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Relations\HasMany;
  use Illuminate\Database\Eloquent\SoftDeletes;

  class Vehicle extends Model
  {
      use HasFactory, SoftDeletes;

      protected $fillable = [
          'brand',
          'model',
          'year',
          'license_plate',
          'color',
          'transmission',
          'seat_capacity',
          'fuel_type',
          'luggage_capacity',
          'vin',
          'engine_number',
          'stnk_number',
          'stnk_expired_date',
          'price_per_day',
          'status',
          'description',
      ];

      protected $casts = [
          'year' => 'integer',
          'seat_capacity' => 'integer',
          'luggage_capacity' => 'integer',
          'stnk_expired_date' => 'date',
          'price_per_day' => 'decimal:2',
      ];

      public function photos(): HasMany
      {
          return $this->hasMany(VehiclePhoto::class)->orderBy('order');
      }

      public function bookings(): HasMany
      {
          return $this->hasMany(Booking::class);
      }
  }
  ```

- [ ] **Step 3: Create VehiclePhoto model**
  Create `app/Models/VehiclePhoto.php`:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  class VehiclePhoto extends Model
  {
      use HasFactory;

      protected $fillable = [
          'vehicle_id',
          'photo_path',
          'order',
      ];

      public function vehicle(): BelongsTo
      {
          return $this->belongsTo(Vehicle::class);
      }
  }
  ```

- [ ] **Step 4: Create Booking model**
  Create `app/Models/Booking.php`:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;
  use Illuminate\Database\Eloquent\Relations\HasOne;
  use Illuminate\Database\Eloquent\SoftDeletes;

  class Booking extends Model
  {
      use HasFactory, SoftDeletes;

      protected $fillable = [
          'booking_number',
          'vehicle_id',
          'user_id',
          'customer_name',
          'customer_phone',
          'customer_email',
          'customer_nik',
          'customer_address',
          'start_date',
          'end_date',
          'total_days',
          'price_per_day',
          'total_price',
          'status',
          'notes',
          'booked_by_admin',
          'admin_id',
      ];

      protected $casts = [
          'start_date' => 'date',
          'end_date' => 'date',
          'total_days' => 'integer',
          'price_per_day' => 'decimal:2',
          'total_price' => 'decimal:2',
          'booked_by_admin' => 'boolean',
      ];

      public function vehicle(): BelongsTo
      {
          return $this->belongsTo(Vehicle::class);
      }

      public function user(): BelongsTo
      {
          return $this->belongsTo(User::class, 'user_id');
      }

      public function admin(): BelongsTo
      {
          return $this->belongsTo(User::class, 'admin_id');
      }

      public function contract(): HasOne
      {
          return $this->hasOne(RentalContract::class);
      }
  }
  ```

- [ ] **Step 5: Create RentalContract model**
  Create `app/Models/RentalContract.php`:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;
  use Illuminate\Database\Eloquent\Relations\HasMany;
  use Illuminate\Database\Eloquent\SoftDeletes;

  class RentalContract extends Model
  {
      use HasFactory, SoftDeletes;

      protected $fillable = [
          'contract_number',
          'booking_id',
          'status',
          'agreed_return_date',
          'actual_return_date',
          'late_days',
          'late_fee_per_day',
          'total_late_fee',
          'signed_at',
          'closed_at',
      ];

      protected $casts = [
          'agreed_return_date' => 'date',
          'actual_return_date' => 'date',
          'late_days' => 'integer',
          'late_fee_per_day' => 'decimal:2',
          'total_late_fee' => 'decimal:2',
          'signed_at' => 'datetime',
          'closed_at' => 'datetime',
      ];

      public function booking(): BelongsTo
      {
          return $this->belongsTo(Booking::class);
      }

      public function documents(): HasMany
      {
          return $this->hasMany(ContractDocument::class, 'contract_id');
      }
  }
  ```

- [ ] **Step 6: Create ContractDocument model**
  Create `app/Models/ContractDocument.php`:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  class ContractDocument extends Model
  {
      use HasFactory;

      protected $fillable = [
          'contract_id',
          'document_type',
          'file_path',
          'file_name',
          'uploaded_by',
      ];

      public function contract(): BelongsTo
      {
          return $this->belongsTo(RentalContract::class);
      }

      public function uploader(): BelongsTo
      {
          return $this->belongsTo(User::class, 'uploaded_by');
      }
  }
  ```

- [ ] **Step 7: Create Setting model**
  Create `app/Models/Setting.php`:
  ```php
  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;

  class Setting extends Model
  {
      use HasFactory;

      protected $fillable = [
          'key',
          'value',
      ];
      
      public static function getValue(string $key, mixed $default = null): mixed
      {
          $setting = self::where('key', $key)->first();
          return $setting ? $setting->value : $default;
      }

      public static function setValue(string $key, ?string $value): void
      {
          self::updateOrCreate(['key' => $key], ['value' => $value]);
      }
  }
  ```

---

### Task 3: Seeders (Roles, Owner, and settings)

**Files:**
- Create: `database/seeders/RolesSeeder.php`
- Create: `database/seeders/OwnerSeeder.php`
- Create: `database/seeders/SettingsSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: Write RolesSeeder**
  Create `database/seeders/RolesSeeder.php`:
  ```php
  <?php

  namespace Database\Seeders;

  use Illuminate\Database\Seeder;
  use Spatie\Permission\Models\Role;

  class RolesSeeder extends Seeder
  {
      public function run(): void
      {
          Role::firstOrCreate(['name' => 'owner']);
          Role::firstOrCreate(['name' => 'admin']);
          Role::firstOrCreate(['name' => 'customer']);
      }
  }
  ```

- [ ] **Step 2: Write OwnerSeeder**
  Create `database/seeders/OwnerSeeder.php`:
  ```php
  <?php

  namespace Database\Seeders;

  use App\Models\User;
  use Illuminate\Database\Seeder;
  use Illuminate\Support\Facades\Hash;

  class OwnerSeeder extends Seeder
  {
      public function run(): void
      {
          $owner = User::firstOrCreate(
              ['email' => 'owner@majujayarental.com'],
              [
                  'name' => 'Owner Maju Jaya',
                  'password' => Hash::make('password'),
                  'phone' => '081234567890',
                  'address' => 'Jl. Maju Jaya No. 1, Jakarta',
                  'is_active' => true,
                  'joined_at' => now(),
              ]
          );

          $owner->assignRole('owner');
      }
  }
  ```

- [ ] **Step 3: Write SettingsSeeder**
  Create `database/seeders/SettingsSeeder.php`:
  ```php
  <?php

  namespace Database\Seeders;

  use App\Models\Setting;
  use Illuminate\Database\Seeder;

  class SettingsSeeder extends Seeder
  {
      public function run(): void
      {
          $defaults = [
              'rental_name' => 'Maju Jaya Rental',
              'rental_logo' => null,
              'rental_address' => 'Jl. Raya Utama No. 100, Jakarta Pusat',
              'rental_phone' => '021-5551234',
              'late_fee_per_day' => '50000.00', // Flat IDR 50.000 per hari denda keterlambatan
          ];

          foreach ($defaults as $key => $value) {
              Setting::firstOrCreate(['key' => $key], ['value' => $value]);
          }
      }
  }
  ```

- [ ] **Step 4: Update DatabaseSeeder**
  Modify `database/seeders/DatabaseSeeder.php` to run our seeders:
  ```php
  <?php

  namespace Database\Seeders;

  use Illuminate\Database\Seeder;

  class DatabaseSeeder extends Seeder
  {
      public function run(): void
      {
          $this->call([
              RolesSeeder::class,
              OwnerSeeder::class,
              SettingsSeeder::class,
          ]);
      }
  }
  ```

- [ ] **Step 5: Run Database Seeder**
  Run: `php artisan db:seed`
  Expected output: Database seeding completed successfully.

---

### Task 4: Authentication Backend

**Files:**
- Create: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Create: `app/Http/Controllers/Auth/RegisteredUserController.php`
- Modify: `routes/web.php`

- [ ] **Step 1: Write Register Controller**
  Create `app/Http/Controllers/Auth/RegisteredUserController.php`:
  ```php
  <?php

  namespace App\Http/Controllers\Auth;

  use App\Http\Controllers\Controller;
  use App\Models\User;
  use Illuminate\Http\RedirectResponse;
  use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
  use Illuminate\Support\Facades\Hash;
  use Illuminate\Validation\Rules;
  use Inertia\Inertia;
  use Inertia\Response;

  class RegisteredUserController extends Controller
  {
      public function create(): Response
      {
          return Inertia::render('auth/pages/Register');
      }

      public function store(Request $request): RedirectResponse
      {
          $request->validate([
              'name' => 'required|string|max:255',
              'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
              'password' => ['required', 'confirmed', Rules\Password::defaults()],
              'phone' => 'required|string|max:20',
              'address' => 'required|string',
              'nik' => 'required|string|max:20|unique:'.User::class,
          ]);

          $user = User::create([
              'name' => $request->name,
              'email' => $request->email,
              'password' => Hash::make($request->password),
              'phone' => $request->phone,
              'address' => $request->address,
              'nik' => $request->nik,
              'joined_at' => now(),
              'is_active' => true,
          ]);

          $user->assignRole('customer');

          Auth::login($user);

          return redirect()->route('customer.dashboard');
      }
  }
  ```

- [ ] **Step 2: Write Login & Logout Controller**
  Create `app/Http/Controllers/Auth/AuthenticatedSessionController.php`:
  ```php
  <?php

  namespace App\Http/Controllers\Auth;

  use App\Http\Controllers\Controller;
  use Illuminate\Http\RedirectResponse;
  use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
  use Inertia\Inertia;
  use Inertia\Response;

  class AuthenticatedSessionController extends Controller
  {
      public function create(): Response
      {
          return Inertia::render('auth/pages/Login');
      }

      public function store(Request $request): RedirectResponse
      {
          $credentials = $request->validate([
              'email' => ['required', 'email'],
              'password' => ['required'],
          ]);

          if (Auth::attempt($credentials, $request->boolean('remember'))) {
              $request->session()->regenerate();

              $user = Auth::user();
              if ($user->hasRole('owner')) {
                  return redirect()->route('owner.dashboard');
              } elseif ($user->hasRole('admin')) {
                  return redirect()->route('admin.dashboard');
              } else {
                  return redirect()->route('customer.dashboard');
              }
          }

          return back()->withErrors([
              'email' => 'Email atau password yang Anda masukkan salah.',
          ])->onlyInput('email');
      }

      public function destroy(Request $request): RedirectResponse
      {
          Auth::guard('web')->logout();

          $request->session()->invalidate();
          $request->session()->regenerateToken();

          return redirect('/');
      }
  }
  ```

- [ ] **Step 3: Update Routing**
  Modify `routes/web.php` to define authentication and dashboard dummy pages:
  ```php
  <?php

  use App\Http\Controllers\Auth\AuthenticatedSessionController;
  use App\Http\Controllers\Auth\RegisteredUserController;
  use Illuminate\Support\Facades\Route;
  use Inertia\Inertia;

  Route::get('/', function () {
      return Inertia::render('landing/pages/Home', [
          'canLogin' => Route::has('login'),
          'canRegister' => Route::has('register'),
      ]);
  })->name('home');

  Route::middleware('guest')->group(function () {
      Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
      Route::post('register', [RegisteredUserController::class, 'store']);
      Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
      Route::post('login', [AuthenticatedSessionController::class, 'store']);
  });

  Route::middleware('auth')->group(function () {
      Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
  });

  // Temporary route structure for testing dashboards and role authorization
  Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
      Route::get('dashboard', function () {
          return Inertia::render('dashboard/pages/OwnerDashboard');
      })->name('dashboard');
  });

  Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
      Route::get('dashboard', function () {
          return Inertia::render('dashboard/pages/AdminDashboard');
      })->name('dashboard');
  });

  Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
      Route::get('dashboard', function () {
          return Inertia::render('dashboard/pages/CustomerDashboard');
      })->name('dashboard');
  });
  ```

---

### Task 5: Role-based Middleware

**Files:**
- Create: `app/Http/Middleware/EnsureUserHasRole.php`
- Modify: `bootstrap/app.php`

- [ ] **Step 1: Write Custom Role Middleware**
  Create `app/Http/Middleware/EnsureUserHasRole.php`:
  ```php
  <?php

  namespace App\Http/Middleware;

  use Closure;
  use Illuminate\Http\Request;
  use Symfony\Component\HttpFoundation\Response;

  class EnsureUserHasRole
  {
      public function handle(Request $request, Closure $next, string $role): Response
      {
          if (!$request->user() || !$request->user()->hasRole($role)) {
              abort(403, 'Akses tidak sah. Peran ' . $role . ' diperlukan.');
          }

          return $next($request);
      }
  }
  ```

- [ ] **Step 2: Register Middleware in bootstrap/app.php**
  Modify `bootstrap/app.php` to register the middleware alias:
  ```php
  <?php

  use Illuminate\Foundation\Application;
  use Illuminate\Foundation\Configuration\Exceptions;
  use Illuminate\Foundation\Configuration\Middleware;

  return Application::configure(basePath: dirname(__DIR__))
      ->withRouting(
          web: __DIR__.'/../routes/web.php',
          commands: __DIR__.'/../routes/console.php',
          health: '/up',
      )
      ->withMiddleware(function (Middleware $middleware) {
          $middleware->web(append: [
              \App\Http\Middleware\HandleInertiaRequests::class,
              \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
          ]);

          $middleware->alias([
              'role' => \App\Http\Middleware\EnsureUserHasRole::class,
          ]);
      })
      ->withExceptions(function (Exceptions $exceptions) {
          //
      })->create();
  ```

---

### Task 6: Vue Authentication Pages (Frontend)

**Files:**
- Create: `resources/js/features/auth/pages/Login.vue`
- Create: `resources/js/features/auth/pages/Register.vue`
- Create: `resources/js/features/landing/pages/Home.vue`
- Create: `resources/js/features/dashboard/pages/OwnerDashboard.vue`
- Create: `resources/js/features/dashboard/pages/AdminDashboard.vue`
- Create: `resources/js/features/dashboard/pages/CustomerDashboard.vue`

- [ ] **Step 1: Create Login.vue**
  Create `resources/js/features/auth/pages/Login.vue`:
  ```vue
  <template>
    <div class="min-h-screen flex items-center justify-center bg-[#F0F0F0] py-12 px-4 sm:px-6 lg:px-8">
      <div v-motion-fade class="max-w-md w-full nb-card bg-white p-8">
        <div class="text-center mb-8">
          <h2 class="text-3xl font-extrabold text-black">Maju Jaya Rental</h2>
          <p class="mt-2 text-sm text-gray-700">Masuk ke akun Anda</p>
        </div>

        <form class="space-y-6" @submit.prevent="submit">
          <div>
            <label for="email" class="block text-sm font-bold text-black mb-1">Alamat Email</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full nb-input p-3"
              placeholder="nama@email.com"
            />
            <span v-if="form.errors.email" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.email }}</span>
          </div>

          <div>
            <label for="password" class="block text-sm font-bold text-black mb-1">Password</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              class="w-full nb-input p-3"
              placeholder="••••••••"
            />
            <span v-if="form.errors.password" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.password }}</span>
          </div>

          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <input
                id="remember"
                v-model="form.remember"
                type="checkbox"
                class="h-4 w-4 text-black border-2 border-black rounded focus:ring-0"
              />
              <label for="remember" class="ml-2 block text-sm font-bold text-black">Ingat Saya</label>
            </div>
          </div>

          <div>
            <button
              type="submit"
              :disabled="form.processing"
              class="w-full nb-btn bg-[#FFDE4D] text-black font-bold p-3 uppercase tracking-wider hover:bg-[#FEE715] transition-colors"
            >
              {{ form.processing ? 'Memproses...' : 'Masuk' }}
            </button>
          </div>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-gray-700">
            Belum punya akun?
            <a href="/register" class="font-bold text-black underline">Daftar sekarang</a>
          </p>
        </div>
      </div>
    </div>
  </template>

  <script setup>
  import { useForm } from '@inertiajs/vue3';

  const form = useForm({
    email: '',
    password: '',
    remember: false,
  });

  const submit = () => {
    form.post('/login', {
      onFinish: () => form.reset('password'),
    });
  };
  </script>
  ```

- [ ] **Step 2: Create Register.vue**
  Create `resources/js/features/auth/pages/Register.vue`:
  ```vue
  <template>
    <div class="min-h-screen flex items-center justify-center bg-[#F0F0F0] py-12 px-4 sm:px-6 lg:px-8">
      <div v-motion-fade class="max-w-md w-full nb-card bg-white p-8">
        <div class="text-center mb-8">
          <h2 class="text-3xl font-extrabold text-black">Maju Jaya Rental</h2>
          <p class="mt-2 text-sm text-gray-700">Pendaftaran Akun Customer Baru</p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
          <div>
            <label for="name" class="block text-sm font-bold text-black mb-1">Nama Lengkap</label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="w-full nb-input p-2"
              placeholder="Nama sesuai KTP"
            />
            <span v-if="form.errors.name" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.name }}</span>
          </div>

          <div>
            <label for="email" class="block text-sm font-bold text-black mb-1">Email</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full nb-input p-2"
              placeholder="nama@email.com"
            />
            <span v-if="form.errors.email" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.email }}</span>
          </div>

          <div>
            <label for="nik" class="block text-sm font-bold text-black mb-1">NIK (Nomor Induk Kependudukan)</label>
            <input
              id="nik"
              v-model="form.nik"
              type="text"
              required
              class="w-full nb-input p-2"
              placeholder="16 digit NIK"
            />
            <span v-if="form.errors.nik" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.nik }}</span>
          </div>

          <div>
            <label for="phone" class="block text-sm font-bold text-black mb-1">No. WhatsApp</label>
            <input
              id="phone"
              v-model="form.phone"
              type="text"
              required
              class="w-full nb-input p-2"
              placeholder="Contoh: 08123456789"
            />
            <span v-if="form.errors.phone" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.phone }}</span>
          </div>

          <div>
            <label for="address" class="block text-sm font-bold text-black mb-1">Alamat Lengkap</label>
            <textarea
              id="address"
              v-model="form.address"
              required
              rows="2"
              class="w-full nb-input p-2"
              placeholder="Alamat tempat tinggal saat ini"
            ></textarea>
            <span v-if="form.errors.address" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.address }}</span>
          </div>

          <div>
            <label for="password" class="block text-sm font-bold text-black mb-1">Password</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              class="w-full nb-input p-2"
              placeholder="Minimal 8 karakter"
            />
            <span v-if="form.errors.password" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.password }}</span>
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-bold text-black mb-1">Konfirmasi Password</label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              required
              class="w-full nb-input p-2"
              placeholder="Ketik ulang password"
            />
          </div>

          <div class="pt-2">
            <button
              type="submit"
              :disabled="form.processing"
              class="w-full nb-btn bg-[#FF6B6B] text-black font-bold p-3 uppercase tracking-wider hover:bg-[#FF5252] transition-colors"
            >
              {{ form.processing ? 'Mendaftarkan...' : 'Daftar' }}
            </button>
          </div>
        </form>

        <div class="mt-4 text-center">
          <p class="text-sm text-gray-700">
            Sudah punya akun?
            <a href="/login" class="font-bold text-black underline">Masuk di sini</a>
          </p>
        </div>
      </div>
    </div>
  </template>

  <script setup>
  import { useForm } from '@inertiajs/vue3';

  const form = useForm({
    name: '',
    email: '',
    nik: '',
    phone: '',
    address: '',
    password: '',
    password_confirmation: '',
  });

  const submit = () => {
    form.post('/register', {
      onFinish: () => form.reset('password', 'password_confirmation'),
    });
  };
  </script>
  ```

- [ ] **Step 3: Create landing and dashboard dummy views**
  Create temporary templates to verify redirection:
  - Create `resources/js/features/landing/pages/Home.vue`:
    ```vue
    <template>
      <div class="min-h-screen bg-[#F0F0F0] flex flex-col items-center justify-center p-6">
        <div class="nb-card bg-white p-8 max-w-lg text-center">
          <h1 class="text-4xl font-extrabold text-black mb-4">Maju Jaya Rental</h1>
          <p class="text-lg text-gray-700 mb-6">Sewa mobil mudah, cepat, dan terpercaya dengan jaminan keamanan dokumen kontrak.</p>
          <div class="flex justify-center gap-4">
            <a href="/login" class="nb-btn bg-[#FFDE4D] py-2 px-6 font-bold">Masuk</a>
            <a href="/register" class="nb-btn bg-[#FF6B6B] py-2 px-6 font-bold text-white">Daftar</a>
          </div>
        </div>
      </div>
    </template>
    ```
  - Create `resources/js/features/dashboard/pages/OwnerDashboard.vue`:
    ```vue
    <template>
      <div class="min-h-screen bg-[#F0F0F0] p-8">
        <div class="nb-card bg-white p-6 max-w-2xl mx-auto">
          <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-extrabold text-black">Owner Dashboard</h1>
            <button @click="logout" class="nb-btn bg-red-400 py-1 px-4 font-bold text-white">Keluar</button>
          </div>
          <p class="text-gray-700">Selamat datang, Owner Maju Jaya Rental!</p>
        </div>
      </div>
    </template>
    <script setup>
    import { router } from '@inertiajs/vue3';
    const logout = () => router.post('/logout');
    </script>
    ```
  - Create `resources/js/features/dashboard/pages/AdminDashboard.vue`:
    ```vue
    <template>
      <div class="min-h-screen bg-[#F0F0F0] p-8">
        <div class="nb-card bg-white p-6 max-w-2xl mx-auto">
          <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-extrabold text-black">Admin Dashboard</h1>
            <button @click="logout" class="nb-btn bg-red-400 py-1 px-4 font-bold text-white">Keluar</button>
          </div>
          <p class="text-gray-700">Selamat datang, Admin Maju Jaya Rental!</p>
        </div>
      </div>
    </template>
    <script setup>
    import { router } from '@inertiajs/vue3';
    const logout = () => router.post('/logout');
    </script>
    ```
  - Create `resources/js/features/dashboard/pages/CustomerDashboard.vue`:
    ```vue
    <template>
      <div class="min-h-screen bg-[#F0F0F0] p-8">
        <div class="nb-card bg-white p-6 max-w-2xl mx-auto">
          <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-extrabold text-black">Customer Portal</h1>
            <button @click="logout" class="nb-btn bg-red-400 py-1 px-4 font-bold text-white">Keluar</button>
          </div>
          <p class="text-gray-700">Selamat datang di portal customer Maju Jaya Rental!</p>
        </div>
      </div>
    </template>
    <script setup>
    import { router } from '@inertiajs/vue3';
    const logout = () => router.post('/logout');
    </script>
    ```

---

### Task 7: Feature Tests

**Files:**
- Create: `tests/Feature/AuthTest.php`

- [ ] **Step 1: Write Authentication and Authorization Pest Tests**
  Create `tests/Feature/AuthTest.php`:
  ```php
  <?php

  use App\Models\User;
  use Spatie\Permission\Models\Role;
  use Illuminate\Support\Facades\Hash;

  beforeEach(function () {
      Role::firstOrCreate(['name' => 'owner']);
      Role::firstOrCreate(['name' => 'admin']);
      Role::firstOrCreate(['name' => 'customer']);
  });

  test('customer can register and is assigned customer role', function () {
      $response = $this->post('/register', [
          'name' => 'Budi Santoso',
          'email' => 'budi@example.com',
          'password' => 'password123',
          'password_confirmation' => 'password123',
          'phone' => '081234567899',
          'address' => 'Jl. Merdeka No. 12, Bandung',
          'nik' => '3273012345678901',
      ]);

      $response->assertRedirect('/customer/dashboard');
      $this->assertDatabaseHas('users', ['email' => 'budi@example.com']);
      
      $user = User::where('email', 'budi@example.com')->first();
      expect($user->hasRole('customer'))->toBeTrue();
      $this->assertAuthenticatedAs($user);
  });

  test('user can login and redirect to appropriate dashboard based on role', function () {
      $owner = User::create([
          'name' => 'Pak Owner',
          'email' => 'owner@example.com',
          'password' => Hash::make('password123'),
          'is_active' => true,
      ]);
      $owner->assignRole('owner');

      $response = $this->post('/login', [
          'email' => 'owner@example.com',
          'password' => 'password123',
      ]);

      $response->assertRedirect('/owner/dashboard');
      $this->assertAuthenticatedAs($owner);
  });

  test('user can logout', function () {
      $user = User::create([
          'name' => 'Budi',
          'email' => 'budi@example.com',
          'password' => Hash::make('password123'),
      ]);

      $this->actingAs($user);

      $response = $this->post('/logout');

      $response->assertRedirect('/');
      $this->assertGuest();
  });

  test('unauthorized role cannot access role-restricted dashboard', function () {
      $customer = User::create([
          'name' => 'Customer Biasa',
          'email' => 'customer@example.com',
          'password' => Hash::make('password123'),
      ]);
      $customer->assignRole('customer');

      $this->actingAs($customer);

      $response = $this->get('/owner/dashboard');

      $response->assertStatus(403);
  });
  ```

- [ ] **Step 2: Run Tests**
  Run: `php artisan test tests/Feature/AuthTest.php`
  Expected output: All 4 tests pass successfully.
