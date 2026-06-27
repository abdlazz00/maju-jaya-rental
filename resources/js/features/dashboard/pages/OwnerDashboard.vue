<template>
  <AdminLayout title="Owner Dashboard" subtitle="Laporan statistik & performa bisnis">
    <div style="display: flex; flex-direction: column; gap: 1.5rem">
      
      <!-- Stats Cards -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem">
        <!-- Revenue Card -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Total Pendapatan</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-green); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
          <p class="stat-value">{{ formatRupiah(stats.total_revenue) }}</p>
        </div>

        <!-- Active Bookings Card -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Booking Aktif</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-yellow); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="black" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
              </svg>
            </div>
          </div>
          <p class="stat-value" style="color: var(--color-yellow-dark)">{{ stats.active_bookings_count }}</p>
        </div>

        <!-- Running Vehicles Card -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Kendaraan Berjalan</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-blue); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.625-9.82a2.25 2.25 0 00-2.24-2.106H6.158L5.47 5.12a2.25 2.25 0 00-2.213 1.88l-.888 5.25" />
              </svg>
            </div>
          </div>
          <p class="stat-value" style="color: var(--color-blue)">{{ stats.running_vehicles_count }}</p>
        </div>

        <!-- Late Fee Collected Card (DO-06) -->
        <div class="nb-stat-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
            <span class="stat-label">Total Denda Diterima</span>
            <div style="width: 2.25rem; height: 2.25rem; background: var(--color-red); border: 2px solid black; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" style="width: 1.25rem; height: 1.25rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
              </svg>
            </div>
          </div>
          <p class="stat-value" style="color: var(--color-red-dark)">{{ formatRupiah(stats.total_late_fee_collected ?? 0) }}</p>
        </div>
      </div>

      <!-- Main Section: Chart & Busiest Vehicles -->
      <div style="display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; align-items: start">
        
        <!-- Monthly Revenue Chart -->
        <div class="nb-card" style="background: white">
          <p class="nb-section-title">Tren Pendapatan Bulanan</p>
          
          <!-- Bar Graph -->
          <div style="margin-top: 1.5rem">
            <div style="display: flex; align-items: flex-start">

              <!-- Y-axis labels (5 levels: 100% → 0) -->
              <div style="width: 52px; height: 220px; flex-shrink: 0; display: flex; flex-direction: column; justify-content: space-between; align-items: flex-end; padding-right: 7px">
                <span style="font-size: 0.57rem; font-weight: 700; color: #6b7280; line-height: 1; white-space: nowrap">{{ formatShort(maxRevenue) }}</span>
                <span style="font-size: 0.57rem; font-weight: 700; color: #6b7280; line-height: 1; white-space: nowrap">{{ formatShort(maxRevenue * 0.75) }}</span>
                <span style="font-size: 0.57rem; font-weight: 700; color: #6b7280; line-height: 1; white-space: nowrap">{{ formatShort(maxRevenue * 0.5) }}</span>
                <span style="font-size: 0.57rem; font-weight: 700; color: #6b7280; line-height: 1; white-space: nowrap">{{ formatShort(maxRevenue * 0.25) }}</span>
                <span style="font-size: 0.57rem; font-weight: 700; color: #6b7280; line-height: 1">0</span>
              </div>

              <!-- Right: bars + x-axis -->
              <div style="flex: 1; min-width: 0">
                <!-- Bars area -->
                <div style="border-left: 3px solid black; border-bottom: 3px solid black; height: 220px; padding: 0 4px; display: flex; align-items: flex-end; justify-content: space-around; position: relative; overflow: visible">

                  <!-- Grid lines (5, matching Y labels) -->
                  <div style="position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: space-between; pointer-events: none">
                    <div style="border-top: 1px dashed #d1d5db; width: 100%"></div>
                    <div style="border-top: 1px dashed #d1d5db; width: 100%"></div>
                    <div style="border-top: 1px dashed #d1d5db; width: 100%"></div>
                    <div style="border-top: 1px dashed #d1d5db; width: 100%"></div>
                    <div style="border-top: 1px dashed #d1d5db; width: 100%"></div>
                  </div>

                  <!-- Individual Bars -->
                  <div
                    v-for="m in stats.monthly_revenue"
                    :key="m.month"
                    style="width: 7%; height: 100%; display: flex; align-items: flex-end; position: relative; cursor: pointer"
                    @mouseenter="hoveredBar = m"
                    @mouseleave="hoveredBar = null"
                  >
                    <!-- Hover Tooltip -->
                    <div
                      v-if="hoveredBar === m"
                      style="
                        position: absolute;
                        bottom: calc(100% + 10px);
                        left: 50%;
                        transform: translateX(-50%);
                        background: #111;
                        color: #fff;
                        padding: 6px 10px;
                        white-space: nowrap;
                        z-index: 20;
                        border: 2px solid black;
                        box-shadow: 3px 3px 0 rgba(0,0,0,0.35);
                        pointer-events: none;
                        text-align: center;
                        line-height: 1.5;
                      "
                    >
                      <div style="font-size: 0.58rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em">{{ m.month }}</div>
                      <div style="font-size: 0.75rem; font-weight: 900; color: #facc15; margin-top: 1px">{{ formatRupiah(m.revenue) }}</div>
                      <!-- Arrow -->
                      <div style="position: absolute; top: 100%; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 6px solid transparent; border-right: 6px solid transparent; border-top: 6px solid #111"></div>
                    </div>

                    <!-- Bar -->
                    <div
                      class="nb-card"
                      style="width: 100%; padding: 0; border-bottom: none; border-radius: 0; transition: height 0.3s ease, background 0.15s, box-shadow 0.15s"
                      :style="{
                        height: getBarHeight(m.revenue),
                        background: hoveredBar === m ? '#22c55e' : 'var(--color-yellow)',
                        boxShadow: hoveredBar === m ? '2px -2px 0 #15803d' : '2px -2px 0 black',
                      }"
                    ></div>
                  </div>
                </div>

                <!-- X-axis labels -->
                <div style="display: flex; justify-content: space-around; padding: 6px 4px 0; margin-left: 3px">
                  <div
                    v-for="m in stats.monthly_revenue"
                    :key="m.month"
                    style="width: 7%; text-align: center; min-width: 0"
                  >
                    <div style="font-size: 0.62rem; font-weight: 800; color: #374151; white-space: nowrap">{{ m.month.split(' ')[0].slice(0, 3) }}</div>
                    <div style="font-size: 0.5rem; color: #9ca3af; white-space: nowrap; margin-top: 1px">{{ m.month.split(' ')[1] }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Busiest Vehicles (Ranking) -->
        <div class="nb-card" style="background: white">
          <p class="nb-section-title">Unit Terlaris (Top 5)</p>
          <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 0.75rem">
            <div v-for="(v, index) in stats.busiest_vehicles" :key="v.id" style="border: 2px solid black; padding: 0.75rem; display: flex; align-items: center; justify-content: space-between; background: #fafafa">
              <div style="display: flex; align-items: center; gap: 0.75rem">
                <!-- Rank Medal/Number -->
                <div 
                  style="width: 1.75rem; height: 1.75rem; border: 2px solid black; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.8rem; font-family: var(--font-mono)"
                  :style="{ background: index === 0 ? 'var(--color-yellow)' : index === 1 ? '#d1d5db' : index === 2 ? '#f59e0b' : 'white' }"
                >
                  {{ index + 1 }}
                </div>
                <div>
                  <p style="font-weight: 800; font-size: 0.85rem">{{ v.brand }} {{ v.model }}</p>
                  <p style="font-size: 0.7rem; color: #6b7280">{{ v.license_plate }}</p>
                </div>
              </div>
              <div style="text-align: right">
                <span class="nb-badge nb-badge-blue" style="font-size: 0.65rem">{{ v.bookings_count }}x Sewa</span>
              </div>
            </div>
            <div v-if="!stats.busiest_vehicles?.length" style="text-align: center; color: #9ca3af; padding: 2rem 0">
              Belum ada data penyewaan.
            </div>
          </div>
        </div>

      </div>

    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  stats: { type: Object, required: true },
});

const hoveredBar = ref(null);

// Calculate height dynamically based on max value in list
const maxRevenue = computed(() => {
  const values = props.stats.monthly_revenue.map(m => m.revenue);
  const max = Math.max(...values);
  return max > 0 ? max : 1;
});

function getBarHeight(revenue) {
  if (revenue <= 0) return '0%';
  const pct = (revenue / maxRevenue.value) * 100;
  return `${Math.max(4, Math.round(pct))}%`;
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}

function formatShort(value) {
  if (value >= 1000000) return `${(value / 1000000).toFixed(1)}jt`;
  if (value >= 1000) return `${Math.round(value / 1000)}rb`;
  return String(Math.round(value));
}
</script>
