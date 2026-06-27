<template>
  <AdminLayout title="Kelola Kendaraan" subtitle="Daftar seluruh armada kendaraan">
    <template #topbar-actions>
      <Link :href="`/${$page.props.auth.role_prefix}/vehicles/create`" class="nb-btn nb-btn-primary">
        + Tambah Kendaraan
      </Link>
    </template>

    <!-- Filters -->
    <div class="flex flex-wrap gap-3 mb-5">
      <input
        v-model="localFilters.search"
        type="text"
        placeholder="Cari merek, model, nopol..."
        class="nb-input"
        style="max-width: 280px"
        @input="debounceFilter"
      />
      <select v-model="localFilters.status" class="nb-input" style="width: auto" @change="applyFilters">
        <option value="">Semua Status</option>
        <option value="available">Tersedia</option>
        <option value="rented">Disewa</option>
        <option value="maintenance">Maintenance</option>
      </select>
      <button
        v-if="localFilters.search || localFilters.status"
        @click="clearFilters"
        class="nb-btn nb-btn-outline nb-btn-sm"
      >
        ✕ Reset
      </button>
    </div>

    <!-- Table -->
    <div class="nb-table-wrapper">
      <table class="nb-table">
        <thead>
          <tr>
            <th>Kendaraan</th>
            <th>Nopol</th>
            <th>Transmisi</th>
            <th>Harga/Hari</th>
            <th>Status</th>
            <th style="text-align: center">Foto</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="vehicles.data.length === 0">
            <td colspan="7" style="text-align: center; padding: 2rem; color: #6b7280; font-weight: 600">
              Tidak ada kendaraan ditemukan.
            </td>
          </tr>
          <tr v-for="vehicle in vehicles.data" :key="vehicle.id" class="animate-fade-in">
            <td>
              <div class="font-bold">{{ vehicle.brand }} {{ vehicle.model }}</div>
              <div style="font-size: 0.75rem; color: #6b7280">{{ vehicle.year }} · {{ vehicle.color }}</div>
            </td>
            <td style="font-family: var(--font-mono); font-weight: 700">{{ vehicle.license_plate }}</td>
            <td style="text-transform: capitalize">{{ vehicle.transmission }}</td>
            <td style="font-family: var(--font-mono); font-weight: 700">{{ formatRupiah(vehicle.price_per_day) }}</td>
            <td>
              <span class="nb-badge" :class="statusBadgeClass(vehicle.status)">
                {{ statusLabel(vehicle.status) }}
              </span>
            </td>
            <td style="text-align: center">
              <span style="font-family: var(--font-mono); font-size: 0.875rem">
                {{ vehicle.photos_count ?? 0 }}/5
              </span>
            </td>
            <td>
              <div class="flex gap-2">
                <Link :href="`/${$page.props.auth.role_prefix}/vehicles/${vehicle.id}`" class="nb-btn nb-btn-dark nb-btn-sm">
                  Detail
                </Link>
                <Link :href="`/${$page.props.auth.role_prefix}/vehicles/${vehicle.id}/edit`" class="nb-btn nb-btn-outline nb-btn-sm">
                  Edit
                </Link>
                <button @click="confirmDelete(vehicle)" class="nb-btn nb-btn-danger nb-btn-sm">
                  Hapus
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="vehicles.last_page > 1" class="flex gap-2 justify-center mt-6">
      <Link
        v-for="link in vehicles.links"
        :key="link.label"
        :href="link.url ?? '#'"
        class="nb-btn nb-btn-sm"
        :class="link.active ? 'nb-btn-dark' : 'nb-btn-outline'"
        v-html="link.label"
      />
    </div>

    <!-- Delete Confirm Modal -->
    <div v-if="deleteTarget" class="nb-modal-overlay" @click.self="deleteTarget = null">
      <div class="nb-modal animate-bounce-in">
        <div class="nb-modal-header">
          <h3 class="font-black" style="font-size: 1.1rem">Hapus Kendaraan?</h3>
          <button @click="deleteTarget = null" style="font-size: 1.5rem; line-height: 1; background: none; border: none; cursor: pointer">&times;</button>
        </div>
        <div class="nb-modal-body">
          <p>
            Yakin ingin menghapus
            <strong>{{ deleteTarget.brand }} {{ deleteTarget.model }}</strong>
            ({{ deleteTarget.license_plate }})?
          </p>
          <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem">
            Data akan di-soft delete dan bisa dipulihkan oleh developer.
          </p>
        </div>
        <div class="nb-modal-footer">
          <button @click="deleteTarget = null" class="nb-btn nb-btn-outline">Batal</button>
          <button @click="doDelete" :disabled="deleting" class="nb-btn nb-btn-danger">
            {{ deleting ? 'Menghapus...' : 'Ya, Hapus' }}
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const page = usePage();
const prefix = page.props.auth.role_prefix || 'admin';

const props = defineProps({
  vehicles: Object,
  filters: Object,
});

// Local reactive filters
const localFilters = reactive({
  search: props.filters?.search ?? '',
  status: props.filters?.status ?? '',
});

let searchTimer = null;

function debounceFilter() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(applyFilters, 400);
}

function applyFilters() {
  router.get(`/${prefix}/vehicles`, localFilters, { preserveState: true, replace: true });
}

function clearFilters() {
  localFilters.search = '';
  localFilters.status = '';
  applyFilters();
}

// Status helpers
function statusLabel(status) {
  return { available: 'Tersedia', rented: 'Disewa', maintenance: 'Maintenance' }[status] ?? status;
}

function statusBadgeClass(status) {
  return {
    'nb-badge-green': status === 'available',
    'nb-badge-orange': status === 'rented',
    'nb-badge-gray': status === 'maintenance',
  };
}

// Format Rupiah
function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(value);
}

// Delete
const deleteTarget = ref(null);
const deleting = ref(false);

function confirmDelete(vehicle) {
  deleteTarget.value = vehicle;
}

function doDelete() {
  if (!deleteTarget.value) return;
  deleting.value = true;
  router.delete(`/${prefix}/vehicles/${deleteTarget.value.id}`, {
    onFinish: () => {
      deleting.value = false;
      deleteTarget.value = null;
    },
  });
}
</script>
