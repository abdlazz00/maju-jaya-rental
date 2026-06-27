<template>
  <AdminLayout :title="isEdit ? 'Edit Booking' : 'Tambah Booking'" subtitle="Buat booking baru (walk-in)">
    <div style="max-width: 52rem">
      <form @submit.prevent="submit">

        <!-- Mode Info -->
        <div class="nb-alert nb-alert-info" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; color: #2563eb; flex-shrink: 0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span style="font-size: 0.875rem">Booking walk-in oleh admin. Kontrak akan diterbitkan otomatis setelah booking dikonfirmasi.</span>
        </div>

        <!-- Pilih Kendaraan -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <p class="nb-section-title" style="margin-bottom: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />
            </svg>
            Pilih Kendaraan
          </p>

          <div>
            <label class="nb-label">Kendaraan *</label>
            <select v-model="form.vehicle_id" class="nb-input" @change="onVehicleChange">
              <option value="">-- Pilih kendaraan tersedia --</option>
              <option v-for="v in availableVehicles" :key="v.id" :value="v.id">
                {{ v.brand }} {{ v.model }} ({{ v.year }}) — {{ v.license_plate }} — {{ formatRupiah(v.price_per_day) }}/hari
              </option>
            </select>
            <span v-if="form.errors.vehicle_id" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.vehicle_id }}</span>
          </div>

          <!-- Price preview -->
          <div
            v-if="selectedVehicle"
            style="
              margin-top: 1rem; padding: 0.875rem; background: var(--color-yellow-light);
              border: 2px solid black; display: flex; gap: 1.5rem; flex-wrap: wrap
            "
          >
            <div>
              <p style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #6b7280">Harga/Hari</p>
              <p style="font-weight: 900; font-family: var(--font-mono)">{{ formatRupiah(selectedVehicle.price_per_day) }}</p>
            </div>
            <div v-if="estimatedDays > 0">
              <p style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #6b7280">Durasi</p>
              <p style="font-weight: 900; font-family: var(--font-mono)">{{ estimatedDays }} hari</p>
            </div>
            <div v-if="estimatedTotal > 0">
              <p style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #6b7280">Total Estimasi</p>
              <p style="font-weight: 900; font-family: var(--font-mono); color: var(--color-black); font-size: 1.125rem">{{ formatRupiah(estimatedTotal) }}</p>
            </div>
          </div>
        </div>

        <!-- Tanggal Sewa -->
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
              <input v-model="form.start_date" type="date" class="nb-input" @change="updateEstimate" />
              <span v-if="form.errors.start_date" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.start_date }}</span>
            </div>
            <div>
              <label class="nb-label">Tanggal Selesai *</label>
              <input v-model="form.end_date" type="date" class="nb-input" :min="form.start_date" @change="updateEstimate" />
              <span v-if="form.errors.end_date" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.end_date }}</span>
            </div>
          </div>
        </div>

        <!-- Data Customer -->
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

        <!-- Catatan -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <label class="nb-label">Catatan</label>
          <textarea v-model="form.notes" rows="3" class="nb-input mt-2" placeholder="Catatan tambahan (opsional)..." />
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 0.75rem; align-items: center">
          <button
            type="submit"
            :disabled="form.processing"
            class="nb-btn nb-btn-primary nb-btn-lg"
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
import { ref, computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  booking:           { type: Object, default: null },
  availableVehicles: { type: Array,  default: () => [] },
});

const isEdit = computed(() => !!props.booking?.id);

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

// Selected vehicle for price preview
const selectedVehicle = computed(() =>
  props.availableVehicles.find(v => v.id == form.vehicle_id) ?? null
);

const estimatedDays = computed(() => {
  if (!form.start_date || !form.end_date) return 0;
  const d = Math.floor((new Date(form.end_date) - new Date(form.start_date)) / 86400000) + 1;
  return Math.max(0, d);
});

const estimatedTotal = computed(() =>
  selectedVehicle.value ? selectedVehicle.value.price_per_day * estimatedDays.value : 0
);

function onVehicleChange() { /* trigger reactivity */ }
function updateEstimate()  { /* trigger reactivity */ }

function submit() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  form.post(`/${prefix}/bookings`);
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
