<template>
  <GuestLayout :can-login="canLogin" :can-register="canRegister">

    <!-- ─── Hero Section ─────────────────────────────────── -->
    <section
      style="
        background: var(--color-black);
        color: white;
        padding: 5rem 1.5rem 4rem;
        position: relative;
        overflow: hidden;
      "
    >
      <!-- Background decoration -->
      <div style="position: absolute; inset: 0; opacity: 0.04; pointer-events: none; background: repeating-linear-gradient(45deg, white 0, white 1px, transparent 0, transparent 50%); background-size: 32px 32px"></div>

      <div style="max-width: 900px; margin: 0 auto; text-align: center; position: relative">
        <div class="animate-fade-in" style="margin-bottom: 1rem">
          <span class="nb-badge nb-badge-yellow" style="font-size: 0.7rem">Rental Terpercaya di Bandung</span>
        </div>

        <h1
          class="animate-slide-in"
          style="
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 1.5rem;
          "
        >
          Sewa Mobil<br>
          <span style="color: var(--color-yellow)">Mudah & Terpercaya</span>
        </h1>

        <p
          class="animate-fade-in"
          style="
            font-size: 1.1rem; color: #d1d5db;
            max-width: 600px; margin: 0 auto 2.5rem;
            line-height: 1.7;
          "
        >
          Armada kendaraan terawat, proses booking cepat, kontrak digital aman.
          Mulai perjalanan Anda bersama Maju Jaya Rental.
        </p>

        <div class="animate-slide-in" style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap">
          <Link href="/book" class="nb-btn nb-btn-primary nb-btn-lg">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />
            </svg>
            Pesan Sekarang
          </Link>
          <a href="#armada" class="nb-btn nb-btn-outline nb-btn-lg" style="color: white; border-color: white">
            Lihat Armada
          </a>
        </div>

        <!-- Stats row -->
        <div style="display: flex; justify-content: center; gap: 3rem; margin-top: 3.5rem; flex-wrap: wrap">
          <div v-for="stat in heroStats" :key="stat.label" style="text-align: center">
            <p style="font-size: 1.75rem; font-weight: 900; font-family: var(--font-mono); color: var(--color-yellow)">{{ stat.value }}</p>
            <p style="font-size: 0.75rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 600">{{ stat.label }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ─── Fitur Unggulan ────────────────────────────────── -->
    <section style="padding: 4rem 1.5rem; background: var(--color-bg)">
      <div style="max-width: 1200px; margin: 0 auto">
        <div style="text-align: center; margin-bottom: 3rem">
          <h2 style="font-weight: 900; margin-bottom: 0.5rem">Mengapa Maju Jaya?</h2>
          <p style="color: #6b7280">Kelebihan yang membuat kami berbeda</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem">
          <div v-for="feature in features" :key="feature.title" class="nb-card" style="text-align: center">
            <div style="width: 3rem; height: 3rem; background: var(--color-yellow); border: 3px solid black; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 22px; height: 22px; color: black" v-html="feature.icon" />
            </div>
            <h3 style="font-weight: 800; font-size: 1rem; margin-bottom: 0.5rem">{{ feature.title }}</h3>
            <p style="color: #6b7280; font-size: 0.875rem; line-height: 1.6">{{ feature.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ─── Armada Tersedia ───────────────────────────────── -->
    <section id="armada" style="padding: 4rem 1.5rem; background: white; border-top: 3px solid black; border-bottom: 3px solid black">
      <div style="max-width: 1200px; margin: 0 auto">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem">
          <div>
            <p style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #6b7280; margin-bottom: 0.25rem">Tersedia Sekarang</p>
            <h2 style="font-weight: 900; margin: 0">Armada Kendaraan</h2>
          </div>
          <Link href="/login" class="nb-btn nb-btn-dark">
            Lihat Semua
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </Link>
        </div>

        <!-- Vehicle Grid -->
        <div v-if="vehicles.length" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem">
          <VehicleCard
            v-for="vehicle in vehicles"
            :key="vehicle.id"
            :vehicle="vehicle"
            @book="onBook"
          />
        </div>

        <!-- Empty state -->
        <div v-else style="text-align: center; padding: 4rem 1rem">
          <div style="width: 5rem; height: 5rem; background: #f3f4f6; border: 3px solid black; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; border-radius: 50%">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#9ca3af" style="width: 2.5rem; height: 2.5rem">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />
            </svg>
          </div>
          <h3 style="font-weight: 700; color: #6b7280; margin-bottom: 0.5rem">Belum ada kendaraan tersedia</h3>
          <p style="color: #9ca3af; font-size: 0.875rem">Hubungi kami untuk informasi lebih lanjut.</p>
        </div>
      </div>
    </section>

    <!-- ─── Simulasi Harga ────────────────────────────────── -->
    <section id="simulasi" style="padding: 4rem 1.5rem; background: var(--color-yellow-light); border-bottom: 3px solid black">
      <div style="max-width: 700px; margin: 0 auto">
        <div style="text-align: center; margin-bottom: 2rem">
          <h2 style="font-weight: 900; margin-bottom: 0.5rem">Simulasi Harga Sewa</h2>
          <p style="color: #6b7280">Hitung estimasi biaya sewa sebelum memesan</p>
        </div>

        <div class="nb-card" style="background: white">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem">
            <div>
              <label class="nb-label">Tanggal Mulai</label>
              <input v-model="simStart" type="date" class="nb-input" :min="today" />
            </div>
            <div>
              <label class="nb-label">Tanggal Selesai</label>
              <input v-model="simEnd" type="date" class="nb-input" :min="simStart || today" />
            </div>
          </div>

          <div>
            <label class="nb-label">Pilih Kendaraan</label>
            <select v-model="simVehicleId" class="nb-input">
              <option value="">-- Pilih kendaraan --</option>
              <option v-for="v in vehicles" :key="v.id" :value="v.id">
                {{ v.brand }} {{ v.model }} — {{ formatRupiah(v.price_per_day) }}/hari
              </option>
            </select>
          </div>

          <!-- Result -->
          <div
            v-if="simResult"
            class="nb-alert nb-alert-success animate-bounce-in"
            style="margin-top: 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem"
          >
            <div>
              <p style="font-size: 0.75rem; font-weight: 700; color: #6b7280; text-transform: uppercase">Estimasi Total</p>
              <p style="font-size: 1.5rem; font-weight: 900; font-family: var(--font-mono); color: var(--color-black)">{{ formatRupiah(simResult.total) }}</p>
              <p style="font-size: 0.75rem; color: #6b7280">{{ simResult.days }} hari × {{ formatRupiah(simResult.pricePerDay) }}</p>
            </div>
            <Link href="/book" class="nb-btn nb-btn-primary">
              Pesan Sekarang
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </Link>
          </div>

          <div v-else-if="simVehicleId && simStart && simEnd && simDays <= 0" class="nb-alert nb-alert-danger" style="margin-top: 1rem; font-size: 0.875rem">
            Tanggal selesai harus setelah tanggal mulai.
          </div>
        </div>
      </div>
    </section>

    <!-- ─── Cara Sewa ─────────────────────────────────────── -->
    <section id="cara-sewa" style="padding: 4rem 1.5rem; background: var(--color-bg)">
      <div style="max-width: 900px; margin: 0 auto; text-align: center">
        <h2 style="font-weight: 900; margin-bottom: 0.5rem">Cara Sewa Kendaraan</h2>
        <p style="color: #6b7280; margin-bottom: 3rem">Proses booking mudah dalam 4 langkah</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; text-align: left">
          <div v-for="(step, idx) in steps" :key="idx" style="position: relative">
            <div style="display: flex; align-items: flex-start; gap: 1rem">
              <div
                style="
                  min-width: 2.5rem; height: 2.5rem;
                  background: var(--color-black); color: var(--color-yellow);
                  border: 3px solid black; box-shadow: var(--shadow-sm);
                  display: flex; align-items: center; justify-content: center;
                  font-weight: 900; font-size: 1rem; font-family: var(--font-mono);
                "
              >{{ idx + 1 }}</div>
              <div>
                <p style="font-weight: 800; font-size: 0.9rem; margin-bottom: 0.25rem">{{ step.title }}</p>
                <p style="font-size: 0.8rem; color: #6b7280; line-height: 1.5">{{ step.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ─── Booking Modal ────────── -->
    <div v-if="selectedVehicle" class="nb-modal-overlay" @click.self="selectedVehicle = null">
      <div class="nb-modal animate-bounce-in">
        <div class="nb-modal-header">
          <h3 style="font-weight: 900; font-size: 1rem">Pesan Kendaraan</h3>
          <button @click="selectedVehicle = null" style="background: none; border: none; cursor: pointer; font-size: 1.5rem; line-height: 1">&times;</button>
        </div>
        <div class="nb-modal-body">
          <p style="margin-bottom: 0.5rem; font-size: 0.9rem">
            Anda memilih: <strong>{{ selectedVehicle.brand }} {{ selectedVehicle.model }}</strong>
          </p>
          <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem">Pesan langsung tanpa perlu membuat akun. Cukup isi nama, nomor WA, dan email Anda.</p>
          <Link href="/book" class="nb-btn nb-btn-primary" style="width: 100%; justify-content: center">
            Pesan Sekarang (Tanpa Login)
          </Link>
        </div>
        <div class="nb-modal-footer" style="border-top: 2px solid #e5e7eb; padding-top: 0.75rem">
          <span style="font-size: 0.8rem; color: #9ca3af">Sudah punya akun?</span>
          <Link href="/login" class="nb-btn nb-btn-outline nb-btn-sm">Masuk</Link>
        </div>
      </div>
    </div>

  </GuestLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import GuestLayout from '@/shared/layouts/GuestLayout.vue';
import VehicleCard from '../components/VehicleCard.vue';

const props = defineProps({
  canLogin:    { type: Boolean, default: true },
  canRegister: { type: Boolean, default: true },
  vehicles:    { type: Array, default: () => [] },
  siteStats:   { type: Object, default: () => ({}) },
});

const heroStats = computed(() => [
  { value: props.siteStats.total_vehicles  ?? 0, label: 'Armada' },
  { value: props.siteStats.total_customers ?? 0, label: 'Pelanggan' },
  { value: props.siteStats.total_completed ?? 0, label: 'Perjalanan Selesai' },
]);

// Features
const features = [
  {
    title: 'Harga Transparan',
    desc: 'Tidak ada biaya tersembunyi. Semua harga tertera jelas termasuk estimasi denda.',
    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />',
  },
  {
    title: 'Kontrak Digital',
    desc: 'Kontrak rental diterbitkan otomatis saat booking dikonfirmasi. Aman dan terdokumentasi.',
    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />',
  },
  {
    title: 'Armada Terawat',
    desc: 'Setiap kendaraan diperiksa secara rutin dan terdokumentasi sebelum diserahkan kepada pelanggan.',
    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />',
  },
];

// Steps
const steps = [
  { title: 'Pilih Kendaraan', desc: 'Lihat armada tersedia dan pilih sesuai kebutuhan.' },
  { title: 'Isi Data & Tanggal', desc: 'Lengkapi data diri dan tentukan tanggal sewa.' },
  { title: 'Konfirmasi Booking', desc: 'Booking dikonfirmasi otomatis beserta kontrak digital.' },
  { title: 'Ambil Kendaraan', desc: 'Datang ke lokasi dan ambil kendaraan sesuai jadwal.' },
];

// Price Simulator
const simStart   = ref('');
const simEnd     = ref('');
const simVehicleId = ref('');
const today      = new Date().toISOString().slice(0, 10);

const simDays = computed(() => {
  if (!simStart.value || !simEnd.value) return 0;
  const d = Math.floor((new Date(simEnd.value) - new Date(simStart.value)) / 86400000) + 1;
  return d;
});

const simResult = computed(() => {
  if (!simVehicleId.value || simDays.value <= 0) return null;
  const vehicle = props.vehicles.find(v => v.id == simVehicleId.value);
  if (!vehicle) return null;
  return {
    days:        simDays.value,
    pricePerDay: vehicle.price_per_day,
    total:       vehicle.price_per_day * simDays.value,
  };
});

// Book modal
const selectedVehicle = ref(null);
function onBook(vehicle) {
  selectedVehicle.value = vehicle;
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>
