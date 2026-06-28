<template>
  <AdminLayout title="Admin Dashboard" subtitle="Ringkasan operasional harian">
    <div style="display: flex; flex-direction: column; gap: 1.5rem">
      
      <!-- Stats Cards -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem">
        <!-- Today's Bookings -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Booking Mulai Hari Ini</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-yellow); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="black" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
            </div>
          </div>
          <p class="stat-value" style="color: var(--color-yellow-dark)">{{ stats.today_bookings_count }}</p>
        </div>

        <!-- Running Contracts -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Kontrak Aktif</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-blue); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
            </div>
          </div>
          <p class="stat-value" style="color: var(--color-blue)">{{ stats.running_contracts_count }}</p>
        </div>

        <!-- Available Vehicles -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Kendaraan Tersedia</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-green); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
          <p class="stat-value" style="color: var(--color-green)">{{ stats.available_vehicles_count }}</p>
        </div>
      </div>

      <!-- Overdue Contracts Alerts -->
      <div class="nb-card" style="background: white">
        <p class="nb-section-title" style="color: var(--color-red); border-bottom-color: var(--color-red)">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 1.1rem; height: 1.1rem; display: inline; margin-right: 0.25rem; vertical-align: -2px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 13.036h.008v.008H12v-.008z" />
          </svg>
          Peringatan Pengembalian Terlambat (Overdue)
        </p>

        <div v-if="stats.overdue_contracts?.length" style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1rem">
          <div 
            v-for="c in stats.overdue_contracts" 
            :key="c.id" 
            class="nb-alert nb-alert-danger" 
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem"
          >
            <div>
              <p style="font-weight: 800; font-size: 0.9rem">
                {{ c.vehicle_name }} ({{ c.license_plate }})
              </p>
              <p style="font-size: 0.75rem; color: #4b5563; margin-top: 0.125rem">
                Penyewa: <strong>{{ c.customer_name }}</strong> ({{ c.customer_phone }}) &bull; Batas: {{ formatDate(c.agreed_date) }}
              </p>
            </div>
            <div style="display: flex; align-items: center; gap: 0.75rem">
              <span class="nb-badge nb-badge-red" style="font-family: var(--font-mono)">+{{ c.late_days }} hari</span>
              <Link :href="`/${$page.props.auth.role_prefix}/contracts/${c.id}`" class="nb-btn nb-btn-dark nb-btn-sm">
                Kelola
              </Link>
            </div>
          </div>
        </div>
        <div v-else style="text-align: center; color: #9ca3af; padding: 2.5rem 1rem">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2.5rem; height: 2.5rem; margin: 0 auto 0.5rem; display: block">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
          </svg>
          <p style="font-weight: 700">Semua unit aman!</p>
          <p style="font-size: 0.8rem; margin-top: 0.125rem">Tidak ada unit sewa yang terlambat dikembalikan hari ini.</p>
        </div>
      </div>

    </div>
  </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

defineProps({
  stats: { type: Object, required: true },
});

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' });
}
</script>
