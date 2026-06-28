<template>
  <AdminLayout title="Manajemen Staff" subtitle="Kelola pengguna administratif (Admin & Owner)">
    <template #topbar-actions>
      <Link href="/owner/staff/create" class="nb-btn nb-btn-primary nb-btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Tambah Staff
      </Link>
    </template>

    <!-- Filters -->
    <div style="display: flex; gap: 0.875rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: flex-end">
      <div style="flex: 1; min-width: 220px">
        <label class="nb-label">Cari Staff</label>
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
            placeholder="Cari nama, email, atau telepon..."
          />
        </div>
      </div>

      <div style="min-width: 160px">
        <label class="nb-label">Status keaktifan</label>
        <select v-model="localStatus" class="nb-input" @change="applyFilter">
          <option value="">Semua Status</option>
          <option value="active">Aktif</option>
          <option value="inactive">Nonaktif</option>
        </select>
      </div>

      <button v-if="hasFilter" @click="resetFilters" class="nb-btn nb-btn-outline">
        Reset
      </button>
    </div>

    <!-- Table -->
    <div class="nb-table-wrapper">
      <table class="nb-table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>No. Telepon</th>
            <th>Role</th>
            <th>Bergabung</th>
            <th>Status</th>
            <th style="text-align: center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="!staff.data?.length">
            <td colspan="7" style="text-align: center; padding: 3rem 1rem; color: #9ca3af">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 3rem; height: 3rem; margin: 0 auto 0.5rem; display: block">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.081 21c-3 0-5.733-.787-8.081-2.17M18 13.626A5.486 5.486 0 0022 12a5.49 5.49 0 00-4-5.356M9 3.5a3.375 3.375 0 100 6.75 3.375 3.375 0 000-6.75zm0 14.306a7 7 0 0111-5.698M7.5 10.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
              </svg>
              Belum ada staff ditemukan.
            </td>
          </tr>
          <tr v-for="s in staff.data" :key="s.id">
            <td style="font-weight: 700">{{ s.name }}</td>
            <td>{{ s.email }}</td>
            <td>{{ s.phone || '-' }}</td>
            <td>
              <span class="nb-badge" :class="s.id === $page.props.auth.user.id || s.roles?.[0]?.name === 'owner' ? 'nb-badge-purple' : 'nb-badge-blue'">
                {{ s.roles?.[0]?.name || 'admin' }}
              </span>
            </td>
            <td>{{ formatDate(s.created_at) }}</td>
            <td>
              <span class="nb-badge" :class="s.is_active ? 'nb-badge-green' : 'nb-badge-red'">
                {{ s.is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td style="text-align: center">
              <div style="display: flex; gap: 0.375rem; justify-content: center">
                <Link :href="`/owner/staff/${s.id}/edit`" class="nb-btn nb-btn-outline nb-btn-sm" style="padding: 0.375rem">
                  Edit
                </Link>
                <button 
                  v-if="s.id !== $page.props.auth.user.id"
                  @click="toggleStatus(s.id)" 
                  class="nb-btn nb-btn-sm"
                  :class="s.is_active ? 'nb-btn-danger' : 'nb-btn-success'"
                  style="padding: 0.375rem"
                >
                  {{ s.is_active ? 'Deaktif' : 'Aktifkan' }}
                </button>
                <Link :href="`/owner/staff/${s.id}/logs`" class="nb-btn nb-btn-dark nb-btn-sm" style="padding: 0.375rem">
                  Logs
                </Link>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div
      v-if="staff.last_page > 1"
      style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem"
    >
      <p style="font-size: 0.8rem; color: #6b7280; font-weight: 600">
        Menampilkan {{ staff.from }}–{{ staff.to }} dari {{ staff.total }} staff
      </p>
      <div style="display: flex; gap: 0.375rem">
        <Link
          v-for="link in staff.links"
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
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  staff:   { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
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
  router.get('/owner/staff', {
    search: localSearch.value || undefined,
    status: localStatus.value || undefined,
  }, { preserveState: true, replace: true });
}

function resetFilters() {
  localSearch.value = '';
  localStatus.value = '';
  router.get('/owner/staff', {}, { preserveState: false });
}

function toggleStatus(id) {
  if (confirm('Ubah status keaktifan staff ini?')) {
    router.patch(`/owner/staff/${id}/toggle-status`, {}, { preserveScroll: true });
  }
}

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' });
}
</script>
