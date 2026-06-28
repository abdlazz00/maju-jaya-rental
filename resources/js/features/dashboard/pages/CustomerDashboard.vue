<template>
  <div style="min-height: 100vh; background: var(--color-bg)">

    <!-- Top Bar -->
    <header style="background: var(--color-black); color: white; border-bottom: 3px solid var(--color-yellow)">
      <div style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; height: 64px; display: flex; align-items: center; justify-content: space-between">
        <div style="display: flex; align-items: center; gap: 0.75rem">
          <div style="width: 2rem; height: 2rem; background: var(--color-yellow); border: 2px solid white; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.7rem; color: black">MJ</div>
          <p style="font-weight: 900; font-size: 0.9rem">Maju Jaya Rental</p>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem">
          <span style="font-size: 0.875rem; color: #d1d5db">{{ $page.props.auth.user?.name }}</span>
          <button @click="logout" class="nb-btn nb-btn-danger nb-btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            Keluar
          </button>
        </div>
      </div>
    </header>

    <main style="max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem">

      <!-- Welcome -->
      <div style="margin-bottom: 2rem">
        <h1 style="font-size: 1.75rem; font-weight: 900; margin-bottom: 0.25rem">
          Selamat datang, {{ firstName }}!
        </h1>
        <p style="color: #6b7280; font-size: 0.9rem">Kelola booking kendaraan Anda di sini.</p>
      </div>

      <!-- Stats Row -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem">
        <div v-for="stat in stats" :key="stat.label" class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <p class="stat-label">{{ stat.label }}</p>
            <div
              style="width: 2rem; height: 2rem; display: flex; align-items: center; justify-content: center; border: 2px solid black"
              :style="{ background: stat.color }"
            >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px; color: white" v-html="stat.icon" />
            </div>
          </div>
          <p class="stat-value" :style="{ color: stat.color }">{{ stat.value }}</p>
        </div>
      </div>

      <!-- Booking History -->
      <div>
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem">
          <h2 style="font-size: 1.1rem; font-weight: 900">Riwayat Booking</h2>
          <Link href="/" class="nb-btn nb-btn-primary nb-btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Pesan Kendaraan
          </Link>
        </div>

        <!-- Empty state -->
        <div v-if="!bookings.length" class="nb-card" style="text-align: center; padding: 3rem">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9ca3af" style="width: 4rem; height: 4rem; margin: 0 auto 1rem; display: block">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
          <p style="font-weight: 700; color: #6b7280; margin-bottom: 0.5rem">Belum ada booking</p>
          <p style="font-size: 0.875rem; color: #9ca3af; margin-bottom: 1.5rem">Mulai pesan kendaraan impian Anda sekarang.</p>
          <Link href="/#armada" class="nb-btn nb-btn-primary">Lihat Armada</Link>
        </div>

        <!-- Booking Table -->
        <div v-else class="nb-table-wrapper">
          <table class="nb-table">
            <thead>
              <tr>
                <th>No. Booking</th>
                <th>Kendaraan</th>
                <th>Tanggal Sewa</th>
                <th>Durasi</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="booking in bookings" :key="booking.id">
                <td>
                  <span style="font-family: var(--font-mono); font-weight: 700; font-size: 0.8rem">{{ booking.booking_number }}</span>
                </td>
                <td>
                  <div>
                    <p style="font-weight: 700; font-size: 0.875rem">{{ booking.vehicle?.brand }} {{ booking.vehicle?.model }}</p>
                    <p style="color: #6b7280; font-size: 0.75rem">{{ booking.vehicle?.license_plate }}</p>
                  </div>
                </td>
                <td>
                  <div style="font-size: 0.8rem">
                    <p style="font-weight: 600">{{ formatDate(booking.start_date) }}</p>
                    <p style="color: #6b7280">s/d {{ formatDate(booking.end_date) }}</p>
                  </div>
                </td>
                <td>
                  <span style="font-family: var(--font-mono); font-weight: 700">{{ booking.total_days }}h</span>
                </td>
                <td>
                  <span style="font-family: var(--font-mono); font-weight: 800; font-size: 0.85rem">{{ formatRupiah(booking.total_price) }}</span>
                </td>
                <td>
                  <span class="nb-badge" :class="statusBadge(booking.status)">{{ statusLabel(booking.status) }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const props = defineProps({
  bookings: { type: Array, default: () => [] },
});

const page      = usePage();
const firstName = computed(() => (page.props.auth?.user?.name ?? '').split(' ')[0]);

const stats = computed(() => [
  {
    label: 'Total Booking',
    value: props.bookings.length,
    color: '#7c3aed',
    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />',
  },
  {
    label: 'Sedang Aktif',
    value: props.bookings.filter(b => b.status === 'active').length,
    color: '#2563eb',
    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
  },
  {
    label: 'Selesai',
    value: props.bookings.filter(b => b.status === 'completed').length,
    color: '#16a34a',
    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
  },
]);

const statusLabel = (s) => ({
  confirmed: 'Confirmed',
  active:    'Aktif',
  completed: 'Selesai',
  cancelled: 'Dibatalkan',
}[s] ?? s);

const statusBadge = (s) => ({
  confirmed: 'nb-badge-yellow',
  active:    'nb-badge-blue',
  completed: 'nb-badge-green',
  cancelled: 'nb-badge-gray',
}[s] ?? 'nb-badge-gray');

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' });
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}

function logout() {
  router.post('/logout');
}
</script>
