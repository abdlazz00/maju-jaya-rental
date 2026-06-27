<template>
  <GuestLayout :can-login="true" :can-register="true">
    <div style="max-width: 720px; margin: 0 auto; padding: 2.5rem 1.5rem">

      <!-- Page Header -->
      <div style="margin-bottom: 2rem">
        <span class="nb-badge nb-badge-yellow" style="font-size: 0.7rem; margin-bottom: 0.75rem; display: inline-block">Tanpa Login</span>
        <h1 style="font-size: 1.75rem; font-weight: 900; margin-bottom: 0.375rem">Pesan Kendaraan</h1>
        <p style="color: #6b7280; font-size: 0.9rem">Isi form di bawah untuk memesan. Tidak perlu membuat akun.</p>
      </div>

      <!-- Flash error from server -->
      <div v-if="$page.props.flash?.error" class="nb-alert nb-alert-danger" style="margin-bottom: 1.5rem">
        {{ $page.props.flash.error }}
      </div>

      <form @submit.prevent="submit">

        <!-- ① Tanggal Sewa -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <h2 class="nb-section-title" style="margin-bottom: 1.25rem">① Pilih Tanggal Sewa</h2>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem">
            <div>
              <label class="nb-label">Tanggal Mulai *</label>
              <input
                v-model="form.start_date"
                type="date"
                class="nb-input"
                :class="{ 'border-red-500': errors.start_date }"
                :min="today"
                @change="onDateChange"
              />
              <p v-if="errors.start_date" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem">{{ errors.start_date }}</p>
            </div>
            <div>
              <label class="nb-label">Tanggal Selesai *</label>
              <input
                v-model="form.end_date"
                type="date"
                class="nb-input"
                :class="{ 'border-red-500': errors.end_date }"
                :min="form.start_date || today"
                @change="onDateChange"
              />
              <p v-if="errors.end_date" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem">{{ errors.end_date }}</p>
            </div>
          </div>

          <!-- Duration preview -->
          <div
            v-if="durationDays > 0"
            style="
              background: #f9fafb; border: 2px solid #e5e7eb;
              padding: 0.625rem 1rem; display: flex; align-items: center; gap: 0.5rem;
              font-size: 0.85rem; font-weight: 600;
            "
          >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; color: #6b7280">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Durasi: <strong>{{ durationDays }} hari</strong>
          </div>
        </div>

        <!-- ② Pilih Kendaraan -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <h2 class="nb-section-title" style="margin-bottom: 1.25rem">② Pilih Kendaraan</h2>
          <p v-if="errors.vehicle_id" style="color: #ef4444; font-size: 0.75rem; margin-bottom: 0.75rem">{{ errors.vehicle_id }}</p>

          <!-- Prompt -->
          <div
            v-if="!datesReady"
            style="
              text-align: center; padding: 2rem 1rem;
              border: 2px dashed #d1d5db; color: #9ca3af; font-size: 0.875rem;
            "
          >
            Pilih tanggal sewa terlebih dahulu untuk melihat kendaraan yang tersedia.
          </div>

          <!-- Loading -->
          <div v-else-if="loadingVehicles" style="text-align: center; padding: 2rem 1rem; color: #6b7280; font-size: 0.875rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px; margin: 0 auto 0.5rem; animation: spin 1s linear infinite">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Memeriksa ketersediaan...
          </div>

          <!-- Fetch error -->
          <div v-else-if="fetchError" class="nb-alert nb-alert-danger">
            {{ fetchError }}
            <button type="button" @click="fetchVehicles" style="margin-left: 0.5rem; text-decoration: underline; background: none; border: none; cursor: pointer; font-size: 0.875rem">Coba lagi</button>
          </div>

          <!-- No vehicles -->
          <div v-else-if="vehicles.length === 0" style="text-align: center; padding: 2rem 1rem; border: 2px dashed #d1d5db">
            <p style="font-weight: 700; color: #374151; margin-bottom: 0.25rem">Tidak ada kendaraan tersedia</p>
            <p style="color: #9ca3af; font-size: 0.875rem">Coba ubah tanggal sewa Anda.</p>
          </div>

          <!-- Vehicle radio cards -->
          <div v-else style="display: flex; flex-direction: column; gap: 0.75rem">
            <label
              v-for="v in vehicles"
              :key="v.id"
              :style="{
                display: 'flex', alignItems: 'center', gap: '1rem',
                padding: '0.875rem 1rem', cursor: 'pointer',
                border: form.vehicle_id === v.id ? '3px solid black' : '2px solid #e5e7eb',
                background: form.vehicle_id === v.id ? '#fefce8' : 'white',
                boxShadow: form.vehicle_id === v.id ? 'var(--shadow-sm)' : 'none',
                transition: 'all 0.1s ease',
              }"
            >
              <input
                v-model="form.vehicle_id"
                type="radio"
                :value="v.id"
                style="accent-color: black; width: 18px; height: 18px; flex-shrink: 0"
              />
              <div style="flex: 1; min-width: 0">
                <p style="font-weight: 800; font-size: 0.95rem; margin-bottom: 0.125rem">
                  {{ v.brand }} {{ v.model }} <span style="font-weight: 500; color: #6b7280">({{ v.year }})</span>
                </p>
                <p style="font-size: 0.75rem; color: #6b7280">
                  {{ v.license_plate }} · {{ v.transmission === 'manual' ? 'Manual' : 'Matic' }} · {{ v.seat_capacity }} kursi
                </p>
              </div>
              <div style="text-align: right; flex-shrink: 0">
                <p style="font-weight: 900; font-family: var(--font-mono); font-size: 1rem">{{ formatRupiah(v.price_per_day) }}</p>
                <p style="font-size: 0.7rem; color: #9ca3af">/ hari</p>
              </div>
            </label>
          </div>

          <!-- Price summary -->
          <div
            v-if="selectedVehicle && durationDays > 0"
            style="
              margin-top: 1rem; padding: 0.875rem 1rem;
              background: var(--color-black); color: white;
              display: flex; align-items: center; justify-content: space-between;
            "
          >
            <div>
              <p style="font-size: 0.75rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em">Estimasi Total</p>
              <p style="font-weight: 900; font-family: var(--font-mono); font-size: 1.25rem; color: var(--color-yellow)">
                {{ formatRupiah(selectedVehicle.price_per_day * durationDays) }}
              </p>
            </div>
            <p style="font-size: 0.8rem; color: #9ca3af">{{ durationDays }} hari × {{ formatRupiah(selectedVehicle.price_per_day) }}</p>
          </div>
        </div>

        <!-- ③ Data Pemesan -->
        <div class="nb-card" style="margin-bottom: 1.25rem">
          <h2 class="nb-section-title" style="margin-bottom: 1.25rem">③ Data Pemesan</h2>

          <div style="display: flex; flex-direction: column; gap: 1rem">
            <div>
              <label class="nb-label">Nama Lengkap *</label>
              <input
                v-model="form.customer_name"
                type="text"
                class="nb-input"
                :class="{ 'border-red-500': errors.customer_name }"
                placeholder="Nama sesuai KTP"
              />
              <p v-if="errors.customer_name" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem">{{ errors.customer_name }}</p>
            </div>

            <div>
              <label class="nb-label">Nomor WhatsApp *</label>
              <input
                v-model="form.customer_phone"
                type="tel"
                class="nb-input"
                :class="{ 'border-red-500': errors.customer_phone }"
                placeholder="08xxxxxxxxxx"
              />
              <p v-if="errors.customer_phone" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem">{{ errors.customer_phone }}</p>
              <p style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.25rem">Kami akan menghubungi Anda melalui WhatsApp untuk konfirmasi.</p>
            </div>

            <div>
              <label class="nb-label">Email *</label>
              <input
                v-model="form.customer_email"
                type="email"
                class="nb-input"
                :class="{ 'border-red-500': errors.customer_email }"
                placeholder="email@contoh.com"
              />
              <p v-if="errors.customer_email" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem">{{ errors.customer_email }}</p>
            </div>

            <div>
              <label class="nb-label">Catatan <span style="color: #9ca3af; font-weight: 400">(opsional)</span></label>
              <textarea
                v-model="form.notes"
                class="nb-input"
                rows="3"
                placeholder="Permintaan khusus, tujuan perjalanan, dll."
                style="resize: vertical"
              />
            </div>
          </div>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="nb-btn nb-btn-primary nb-btn-lg"
          :disabled="!canSubmit || submitting"
          style="width: 100%; justify-content: center"
        >
          <svg v-if="submitting" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; animation: spin 1s linear infinite">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
          </svg>
          {{ submitting ? 'Memproses...' : 'Konfirmasi Pemesanan' }}
        </button>

        <p style="text-align: center; font-size: 0.8rem; color: #9ca3af; margin-top: 0.75rem">
          Sudah punya akun?
          <a href="/login" style="color: var(--color-black); font-weight: 700; text-decoration: none">Masuk di sini</a>
        </p>

      </form>
    </div>
  </GuestLayout>
</template>

<script setup>
import { ref, computed, reactive } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import GuestLayout from '@/shared/layouts/GuestLayout.vue';

const page = usePage();

const today = new Date().toISOString().slice(0, 10);

const form = reactive({
  vehicle_id:     null,
  customer_name:  '',
  customer_phone: '',
  customer_email: '',
  start_date:     '',
  end_date:       '',
  notes:          '',
});

const errors    = ref({});
const vehicles  = ref([]);
const loadingVehicles = ref(false);
const fetchError      = ref('');
const submitting      = ref(false);

const datesReady = computed(() =>
  !!(form.start_date && form.end_date && form.end_date >= form.start_date)
);

const durationDays = computed(() => {
  if (!datesReady.value) return 0;
  return Math.floor((new Date(form.end_date) - new Date(form.start_date)) / 86400000) + 1;
});

const selectedVehicle = computed(() =>
  vehicles.value.find(v => v.id === form.vehicle_id) ?? null
);

const canSubmit = computed(() =>
  datesReady.value &&
  !!form.vehicle_id &&
  !!form.customer_name.trim() &&
  !!form.customer_phone.trim() &&
  !!form.customer_email.trim() &&
  !loadingVehicles.value &&
  !submitting.value
);

async function fetchVehicles() {
  if (!datesReady.value) return;
  loadingVehicles.value = true;
  fetchError.value = '';
  form.vehicle_id = null;
  vehicles.value = [];

  try {
    const res = await fetch(
      `/vehicles/check-available?start_date=${form.start_date}&end_date=${form.end_date}`
    );
    if (!res.ok) throw new Error('Gagal memuat data');
    vehicles.value = await res.json();
  } catch (e) {
    fetchError.value = 'Gagal memuat kendaraan. Periksa koneksi Anda dan coba lagi.';
  } finally {
    loadingVehicles.value = false;
  }
}

function onDateChange() {
  if (datesReady.value) fetchVehicles();
}

function submit() {
  errors.value = {};
  submitting.value = true;
  router.post('/book', { ...form }, {
    onError(err) {
      errors.value = err;
      submitting.value = false;
    },
    onFinish() {
      submitting.value = false;
    },
  });
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>

<style scoped>
@keyframes spin { to { transform: rotate(360deg); } }
</style>
