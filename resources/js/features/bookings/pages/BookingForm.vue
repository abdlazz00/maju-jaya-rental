<template>
  <AdminLayout :title="isEdit ? 'Edit Booking' : 'Tambah Booking'" subtitle="Buat booking baru (walk-in)" :breadcrumbs="breadcrumbs">
    <div style="max-width: 52rem">
      <form @submit.prevent="submit">

        <!-- Mode Info -->
        <div class="nb-alert nb-alert-info" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; color: #2563eb; flex-shrink: 0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span style="font-size: 0.875rem">Booking walk-in oleh admin. Pilih tanggal terlebih dahulu untuk melihat kendaraan yang tersedia.</span>
        </div>

        <!-- ① Tanggal Sewa (FIRST) -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <p class="nb-section-title" style="margin-bottom: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Tanggal Sewa
          </p>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem">
            <div>
              <label class="nb-label">Tanggal Mulai *</label>
              <input
                v-model="form.start_date"
                type="date"
                class="nb-input"
                :min="today"
                @change="onDateChange"
              />
              <span v-if="form.errors.start_date" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.start_date }}</span>
            </div>
            <div>
              <label class="nb-label">Tanggal Selesai *</label>
              <input
                v-model="form.end_date"
                type="date"
                class="nb-input"
                :min="form.start_date || today"
                @change="onDateChange"
              />
              <span v-if="form.errors.end_date" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.end_date }}</span>
            </div>
          </div>

          <!-- Duration preview -->
          <div v-if="estimatedDays > 0" style="margin-top: 0.75rem; font-size: 0.8rem; color: #6b7280; font-weight: 600">
            Durasi: <span style="color: #111; font-weight: 800">{{ estimatedDays }} hari</span>
          </div>
        </div>

        <!-- ② Pilih Kendaraan (appears after dates filled) -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <p class="nb-section-title" style="margin-bottom: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />
            </svg>
            Pilih Kendaraan
          </p>

          <!-- Prompt: belum pilih tanggal -->
          <div
            v-if="!datesReady"
            style="padding: 1.5rem; text-align: center; background: #f9fafb; border: 2px dashed #d1d5db; color: #9ca3af"
          >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem; height: 2rem; margin: 0 auto 0.5rem; display: block; color: #d1d5db">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p style="font-size: 0.85rem; font-weight: 600">Pilih tanggal mulai dan selesai terlebih dahulu</p>
            <p style="font-size: 0.75rem; margin-top: 0.25rem">Kendaraan yang tersedia akan muncul di sini</p>
          </div>

          <!-- Loading state -->
          <div
            v-else-if="loadingVehicles"
            style="padding: 1.5rem; text-align: center; color: #6b7280"
          >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.5rem; height: 1.5rem; margin: 0 auto 0.5rem; display: block; animation: spin 1s linear infinite">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <p style="font-size: 0.85rem; font-weight: 600">Memeriksa ketersediaan kendaraan...</p>
          </div>

          <!-- Error state -->
          <div
            v-else-if="fetchError"
            style="padding: 1.25rem; background: #fef2f2; border: 2px solid #dc2626; color: #dc2626; font-size: 0.85rem; font-weight: 600"
          >
            {{ fetchError }}
            <button type="button" @click="fetchVehicles" style="margin-left: 0.75rem; text-decoration: underline; background: none; border: none; cursor: pointer; color: #dc2626; font-weight: 700">Coba lagi</button>
          </div>

          <!-- No vehicles available -->
          <div
            v-else-if="datesReady && !loadingVehicles && vehicles.length === 0"
            style="padding: 1.5rem; text-align: center; background: #fffbeb; border: 2px solid #fbbf24; color: #92400e"
          >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem; height: 2rem; margin: 0 auto 0.5rem; display: block">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
            <p style="font-size: 0.875rem; font-weight: 700">Tidak ada kendaraan tersedia</p>
            <p style="font-size: 0.75rem; margin-top: 0.25rem">Semua kendaraan sudah dibooking pada tanggal tersebut. Coba pilih tanggal lain.</p>
          </div>

          <!-- Vehicle list -->
          <template v-else-if="vehicles.length > 0">
            <div style="margin-bottom: 0.5rem; font-size: 0.75rem; color: #6b7280; font-weight: 600">
              {{ vehicles.length }} kendaraan tersedia pada tanggal tersebut
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.5rem">
              <label
                v-for="v in vehicles"
                :key="v.id"
                style="display: flex; align-items: center; gap: 0.875rem; padding: 0.875rem; border: 2px solid; cursor: pointer; transition: all 0.15s"
                :style="{
                  borderColor: form.vehicle_id == v.id ? 'black' : '#e5e7eb',
                  background:  form.vehicle_id == v.id ? 'var(--color-yellow-light, #fefce8)' : '#fafafa',
                  boxShadow:   form.vehicle_id == v.id ? '3px 3px 0 black' : 'none',
                }"
              >
                <input
                  type="radio"
                  :value="v.id"
                  v-model="form.vehicle_id"
                  style="width: 1rem; height: 1rem; flex-shrink: 0; accent-color: black"
                />
                <!-- Vehicle info -->
                <div style="flex: 1; min-width: 0">
                  <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap">
                    <span style="font-weight: 800; font-size: 0.9rem">{{ v.brand }} {{ v.model }}</span>
                    <span style="font-size: 0.7rem; color: #6b7280">{{ v.year }}</span>
                    <span class="nb-badge nb-badge-green" style="font-size: 0.6rem">Tersedia</span>
                  </div>
                  <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.2rem">
                    {{ v.license_plate }} &bull; {{ v.transmission }} &bull; {{ v.seat_capacity }} kursi
                  </div>
                </div>
                <!-- Price -->
                <div style="text-align: right; flex-shrink: 0">
                  <div style="font-weight: 900; font-family: var(--font-mono); font-size: 0.875rem">{{ formatRupiah(v.price_per_day) }}</div>
                  <div style="font-size: 0.65rem; color: #6b7280">/hari</div>
                </div>
              </label>
            </div>

            <span v-if="form.errors.vehicle_id" style="display: block; margin-top: 0.5rem; color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.vehicle_id }}</span>

            <!-- Price summary -->
            <div
              v-if="selectedVehicle"
              style="margin-top: 1rem; padding: 0.875rem; background: var(--color-yellow-light, #fefce8); border: 2px solid black; display: flex; gap: 1.5rem; flex-wrap: wrap"
            >
              <div>
                <p style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #6b7280">Harga/Hari</p>
                <p style="font-weight: 900; font-family: var(--font-mono)">{{ formatRupiah(selectedVehicle.price_per_day) }}</p>
              </div>
              <div>
                <p style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #6b7280">Durasi</p>
                <p style="font-weight: 900; font-family: var(--font-mono)">{{ estimatedDays }} hari</p>
              </div>
              <div>
                <p style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #6b7280">Total Estimasi</p>
                <p style="font-weight: 900; font-family: var(--font-mono); color: var(--color-black); font-size: 1.125rem">{{ formatRupiah(estimatedTotal) }}</p>
              </div>
            </div>
          </template>
        </div>

        <!-- ③ Data Customer -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <p class="nb-section-title" style="margin-bottom: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Data Customer
          </p>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem">
            <div style="grid-column: 1 / -1">
              <label class="nb-label">Nama Lengkap *</label>
              <input v-model="form.customer_name" class="nb-input" placeholder="Budi Santoso" />
              <span v-if="form.errors.customer_name" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.customer_name }}</span>
            </div>
            <div>
              <label class="nb-label">No. Telepon *</label>
              <input v-model="form.customer_phone" class="nb-input" placeholder="08xxxxxxxxxx" />
              <span v-if="form.errors.customer_phone" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.customer_phone }}</span>
            </div>
            <div>
              <label class="nb-label">Email</label>
              <input v-model="form.customer_email" type="email" class="nb-input" placeholder="email@example.com" />
            </div>
            <div>
              <label class="nb-label">NIK</label>
              <input v-model="form.customer_nik" class="nb-input" placeholder="3273XXXXXXXXXXXX" maxlength="16" />
            </div>
            <div style="grid-column: 1 / -1">
              <label class="nb-label">Alamat</label>
              <textarea v-model="form.customer_address" rows="2" class="nb-input" placeholder="Alamat lengkap customer" />
            </div>
          </div>
        </div>

        <!-- ④ Catatan -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <label class="nb-label">Catatan</label>
          <textarea v-model="form.notes" rows="3" class="nb-input mt-2" placeholder="Catatan tambahan (opsional)..." />
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 0.75rem; align-items: center">
          <button
            type="submit"
            :disabled="form.processing || !canSubmit"
            class="nb-btn nb-btn-primary nb-btn-lg"
            :style="!canSubmit ? 'opacity: 0.5; cursor: not-allowed' : ''"
          >
            <svg v-if="form.processing" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; animation: spin 1s linear infinite">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ form.processing ? 'Memproses...' : 'Konfirmasi Booking' }}
          </button>
          <Link :href="`/${$page.props.auth.role_prefix}/bookings`" class="nb-btn nb-btn-outline nb-btn-lg">Batal</Link>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  booking: { type: Object, default: null },
});

const isEdit = computed(() => !!props.booking?.id);

const page = usePage();
const _prefix = page.props.auth?.role_prefix || 'admin';
const breadcrumbs = computed(() => [
  { label: 'Dashboard', href: `/${_prefix}/dashboard` },
  { label: 'Booking', href: `/${_prefix}/bookings` },
  { label: isEdit.value ? 'Edit Booking' : 'Tambah Booking' },
]);

const today = new Date().toISOString().split('T')[0];

const form = useForm({
  vehicle_id:       props.booking?.vehicle_id ?? '',
  customer_name:    props.booking?.customer_name ?? '',
  customer_phone:   props.booking?.customer_phone ?? '',
  customer_email:   props.booking?.customer_email ?? '',
  customer_nik:     props.booking?.customer_nik ?? '',
  customer_address: props.booking?.customer_address ?? '',
  start_date:       props.booking?.start_date ?? '',
  end_date:         props.booking?.end_date ?? '',
  notes:            props.booking?.notes ?? '',
  mode:             'walkin',
});

// Availability state
const vehicles       = ref([]);
const loadingVehicles = ref(false);
const fetchError     = ref('');

const datesReady = computed(() =>
  !!(form.start_date && form.end_date && form.end_date >= form.start_date)
);

async function fetchVehicles() {
  if (!datesReady.value) return;

  loadingVehicles.value = true;
  fetchError.value      = '';
  vehicles.value        = [];
  form.vehicle_id       = '';

  try {
    const res = await fetch(
      `/${_prefix}/vehicles/available?start_date=${form.start_date}&end_date=${form.end_date}`,
      { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } }
    );
    if (!res.ok) throw new Error();
    vehicles.value = await res.json();
  } catch {
    fetchError.value = 'Gagal memeriksa ketersediaan kendaraan. Coba lagi.';
  } finally {
    loadingVehicles.value = false;
  }
}

function onDateChange() {
  if (datesReady.value) fetchVehicles();
}

// Computed helpers
const selectedVehicle = computed(() =>
  vehicles.value.find(v => v.id == form.vehicle_id) ?? null
);

const estimatedDays = computed(() => {
  if (!form.start_date || !form.end_date) return 0;
  const d = Math.floor((new Date(form.end_date) - new Date(form.start_date)) / 86400000) + 1;
  return Math.max(0, d);
});

const estimatedTotal = computed(() =>
  selectedVehicle.value ? selectedVehicle.value.price_per_day * estimatedDays.value : 0
);

const canSubmit = computed(() =>
  datesReady.value && !!form.vehicle_id && !loadingVehicles.value
);

// If editing, pre-populate vehicles list so the selected vehicle shows
watch(() => props.booking, (b) => {
  if (b?.vehicle_id && datesReady.value) fetchVehicles();
}, { immediate: true });

function submit() {
  form.post(`/${_prefix}/bookings`);
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>

<style scoped>
@keyframes spin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}
</style>
