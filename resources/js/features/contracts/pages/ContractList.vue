<template>
  <AdminLayout title="Manajemen Kontrak" subtitle="Daftar semua kontrak rental kendaraan">

    <!-- Filters Bar -->
    <div style="display: flex; gap: 0.875rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: flex-end">
      <!-- Search -->
      <div style="flex: 1; min-width: 220px">
        <label class="nb-label">Cari Kontrak</label>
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
            placeholder="No. Kontrak, No. Booking, nama customer..."
          />
        </div>
      </div>

      <!-- Status filter -->
      <div style="min-width: 160px">
        <label class="nb-label">Status</label>
        <select v-model="localStatus" class="nb-input" @change="applyFilter">
          <option value="">Semua Status</option>
          <option value="pending">Pending</option>
          <option value="confirmed">Aktif (Confirmed)</option>
          <option value="returned">Returned</option>
          <option value="closed">Closed</option>
        </select>
      </div>

      <!-- Reset -->
      <button v-if="hasFilter" @click="resetFilters" class="nb-btn nb-btn-outline" style="align-self: flex-end">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
        Reset
      </button>
    </div>

    <!-- Table -->
    <div class="nb-table-wrapper">
      <table class="nb-table">
        <thead>
          <tr>
            <th>No. Kontrak</th>
            <th>No. Booking</th>
            <th>Customer</th>
            <th>Kendaraan</th>
            <th>Tgl Kembali (Agreed)</th>
            <th>Tgl Kembali (Actual)</th>
            <th>Denda</th>
            <th>Status</th>
            <th style="text-align: center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="!contracts.data?.length">
            <td colspan="9" style="text-align: center; padding: 3rem 1rem; color: #9ca3af">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 3rem; height: 3rem; margin: 0 auto 0.5rem; display: block">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
              Belum ada kontrak
            </td>
          </tr>
          <tr v-for="contract in contracts.data" :key="contract.id">
            <td>
              <span style="font-family: var(--font-mono); font-size: 0.8rem; font-weight: 700">{{ contract.contract_number }}</span>
            </td>
            <td>
              <span style="font-family: var(--font-mono); font-size: 0.8rem; color: #4b5563">{{ contract.booking?.booking_number }}</span>
            </td>
            <td>
              <div>
                <p style="font-weight: 700; font-size: 0.875rem">{{ contract.booking?.customer_name }}</p>
                <p style="color: #6b7280; font-size: 0.75rem">{{ contract.booking?.customer_phone }}</p>
              </div>
            </td>
            <td>
              <div>
                <p style="font-weight: 600; font-size: 0.825rem">{{ contract.booking?.vehicle?.brand }} {{ contract.booking?.vehicle?.model }}</p>
                <p style="color: #6b7280; font-size: 0.75rem">{{ contract.booking?.vehicle?.license_plate }}</p>
              </div>
            </td>
            <td>
              <span style="font-size: 0.8rem; font-weight: 600">{{ formatDate(contract.agreed_return_date) }}</span>
            </td>
            <td>
              <span style="font-size: 0.8rem">{{ contract.actual_return_date ? formatDate(contract.actual_return_date) : '-' }}</span>
            </td>
            <td>
              <div v-if="contract.total_late_fee > 0">
                <p style="font-family: var(--font-mono); font-weight: 800; font-size: 0.85rem; color: var(--color-red)">
                  {{ formatRupiah(contract.total_late_fee) }}
                </p>
                <p style="font-size: 0.65rem; color: #dc2626; font-weight: 600">({{ contract.late_days }} hari)</p>
              </div>
              <span v-else style="font-family: var(--font-mono); font-size: 0.85rem; color: #6b7280">-</span>
            </td>
            <td>
              <span class="nb-badge" :class="statusBadge(contract.status)">{{ statusLabel(contract.status) }}</span>
            </td>
            <td style="text-align: center">
              <Link :href="`/${$page.props.auth.role_prefix}/contracts/${contract.id}`" class="nb-btn nb-btn-outline nb-btn-sm">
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
      v-if="contracts.last_page > 1"
      style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem"
    >
      <p style="font-size: 0.8rem; color: #6b7280; font-weight: 600">
        Menampilkan {{ contracts.from }}–{{ contracts.to }} dari {{ contracts.total }} kontrak
      </p>
      <div style="display: flex; gap: 0.375rem">
        <Link
          v-for="link in contracts.links"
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
  contracts: { type: Object, required: true },
  filters:   { type: Object, default: () => ({}) },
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
  router.get(`/${prefix}/contracts`, {
    search: localSearch.value || undefined,
    status: localStatus.value || undefined,
  }, { preserveState: true, replace: true });
}

function resetFilters() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  localSearch.value = '';
  localStatus.value = '';
  router.get(`/${prefix}/contracts`, {}, { preserveState: false });
}

const statusLabel = (s) => ({
  pending:   'Pending',
  confirmed: 'Aktif (Confirmed)',
  returned:  'Returned',
  closed:    'Closed',
}[s] ?? s);

const statusBadge = (s) => ({
  pending:   'nb-badge-yellow',
  confirmed: 'nb-badge-blue',
  returned:  'nb-badge-orange',
  closed:    'nb-badge-green',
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
