<template>
  <AdminLayout title="Manajemen Booking" subtitle="Daftar semua transaksi booking">

    <!-- Filters Bar -->
    <div style="display: flex; gap: 0.875rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: flex-end">
      <!-- Search -->
      <div style="flex: 1; min-width: 220px">
        <label class="nb-label">Cari Booking</label>
        <div style="position: relative">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
            style="width: 16px; height: 16px; position: absolute; left: 0.625rem; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            v-model="localSearch"
            @input="debouncedSearch"
            class="nb-input"
            style="padding-left: 2.25rem"
            placeholder="Nomor booking atau nama customer..."
          />
        </div>
      </div>

      <!-- Status filter -->
      <div style="min-width: 160px">
        <label class="nb-label">Status</label>
        <select v-model="localStatus" class="nb-input" @change="applyFilter">
          <option value="">Semua Status</option>
          <option value="confirmed">Confirmed</option>
          <option value="active">Active</option>
          <option value="completed">Completed</option>
          <option value="cancelled">Cancelled</option>
        </select>
      </div>

      <!-- Reset -->
      <button v-if="hasFilter" @click="resetFilters" class="nb-btn nb-btn-outline" style="align-self: flex-end">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
        Reset
      </button>

      <!-- Add Booking -->
      <Link :href="`/${$page.props.auth.role_prefix}/bookings/create`" class="nb-btn nb-btn-primary" style="align-self: flex-end">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Booking
      </Link>
    </div>

    <!-- Table -->
    <div class="nb-table-wrapper">
      <table class="nb-table">
        <thead>
          <tr>
            <th>No. Booking</th>
            <th>Kendaraan</th>
            <th>Customer</th>
            <th>Tanggal</th>
            <th>Durasi</th>
            <th>Total</th>
            <th>Status</th>
            <th style="text-align: center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="!bookings.data?.length">
            <td colspan="8" style="text-align: center; padding: 3rem 1rem; color: #9ca3af">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 3rem; height: 3rem; margin: 0 auto 0.5rem; display: block">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              Belum ada booking
            </td>
          </tr>
          <tr v-for="booking in bookings.data" :key="booking.id">
            <td>
              <span style="font-family: var(--font-mono); font-size: 0.8rem; font-weight: 700">{{ booking.booking_number }}</span>
            </td>
            <td>
              <div>
                <p style="font-weight: 700; font-size: 0.875rem">{{ booking.vehicle?.brand }} {{ booking.vehicle?.model }}</p>
                <p style="color: #6b7280; font-size: 0.75rem">{{ booking.vehicle?.license_plate }}</p>
              </div>
            </td>
            <td>
              <div>
                <p style="font-weight: 600; font-size: 0.875rem">{{ booking.customer_name }}</p>
                <p style="color: #6b7280; font-size: 0.75rem">{{ booking.customer_phone }}</p>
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
            <td style="text-align: center">
              <Link :href="`/${$page.props.auth.role_prefix}/bookings/${booking.id}`" class="nb-btn nb-btn-outline nb-btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Detail
              </Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div
      v-if="bookings.last_page > 1"
      style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem"
    >
      <p style="font-size: 0.8rem; color: #6b7280; font-weight: 600">
        Menampilkan {{ bookings.from }}–{{ bookings.to }} dari {{ bookings.total }} booking
      </p>
      <div style="display: flex; gap: 0.375rem">
        <Link
          v-for="link in bookings.links"
          :key="link.label"
          :href="link.url ?? '#'"
          :class="['nb-btn nb-btn-sm', link.active ? 'nb-btn-primary' : 'nb-btn-outline', !link.url ? 'opacity-40 cursor-not-allowed' : '']"
          v-html="link.label"
          :style="!link.url ? 'pointer-events: none' : ''"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  bookings: { type: Object, required: true },
  filters:  { type: Object, default: () => ({}) },
});

const localSearch = ref(props.filters.search ?? '');
const localStatus = ref(props.filters.status ?? '');

const hasFilter = computed(() => localSearch.value || localStatus.value);

let debounceTimer = null;
function debouncedSearch() {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(applyFilter, 350);
}

function applyFilter() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  router.get(`/${prefix}/bookings`, {
    search: localSearch.value || undefined,
    status: localStatus.value || undefined,
  }, { preserveState: true, replace: true });
}

function resetFilters() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  localSearch.value = '';
  localStatus.value = '';
  router.get(`/${prefix}/bookings`, {}, { preserveState: false });
}

const statusLabel = (s) => ({
  confirmed: 'Confirmed',
  active:    'Active',
  completed: 'Completed',
  cancelled: 'Cancelled',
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
</script>
