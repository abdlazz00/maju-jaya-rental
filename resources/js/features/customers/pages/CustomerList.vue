<template>
  <AdminLayout title="Manajemen Customer" subtitle="Kelola data pelanggan terdaftar">
    <template #topbar-actions>
      <button @click="openAddModal" class="nb-btn nb-btn-primary nb-btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Daftarkan Customer
      </button>
    </template>

    <!-- Search filter -->
    <div style="display: flex; gap: 0.875rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: flex-end">
      <div style="flex: 1; min-width: 220px">
        <label class="nb-label">Cari Customer</label>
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
            placeholder="Cari nama, email, telepon, atau NIK..."
          />
        </div>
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
            <th>NIK</th>
            <th>Bergabung</th>
            <th style="text-align: center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="!customers.data?.length">
            <td colspan="6" style="text-align: center; padding: 3rem 1rem; color: #9ca3af">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 3rem; height: 3rem; margin: 0 auto 0.5rem; display: block">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
              </svg>
              Belum ada data customer.
            </td>
          </tr>
          <tr v-for="c in customers.data" :key="c.id">
            <td style="font-weight: 700">{{ c.name }}</td>
            <td>{{ c.email }}</td>
            <td>{{ c.phone || '-' }}</td>
            <td>
              <span style="font-family: var(--font-mono); font-size: 0.8rem">{{ c.nik || '-' }}</span>
            </td>
            <td>{{ formatDate(c.created_at) }}</td>
            <td style="text-align: center">
              <div style="display: flex; gap: 0.375rem; justify-content: center">
                <Link :href="`/${$page.props.auth.role_prefix}/customers/${c.id}`" class="nb-btn nb-btn-outline nb-btn-sm" style="padding: 0.375rem">
                  Detail
                </Link>
                <button @click="openEditModal(c)" class="nb-btn nb-btn-outline nb-btn-sm" style="padding: 0.375rem">
                  Edit
                </button>
                <button @click="confirmDelete(c.id)" class="nb-btn nb-btn-danger nb-btn-sm" style="padding: 0.375rem">
                  Hapus
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div
      v-if="customers.last_page > 1"
      style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem"
    >
      <p style="font-size: 0.8rem; color: #6b7280; font-weight: 600">
        Menampilkan {{ customers.from }}–{{ customers.to }} dari {{ customers.total }} customer
      </p>
      <div style="display: flex; gap: 0.375rem">
        <Link
          v-for="link in customers.links"
          :key="link.label"
          :href="link.url ?? '#'"
          :class="['nb-btn nb-btn-sm', link.active ? 'nb-btn-primary' : 'nb-btn-outline', !link.url ? 'opacity-40 cursor-not-allowed' : '']"
          v-html="link.label"
          :style="!link.url ? 'pointer-events: none' : ''"
        />
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div v-if="showModal" class="nb-modal-overlay" @click.self="showModal = false">
      <div class="nb-modal animate-bounce-in">
        <div class="nb-modal-header">
          <h3 style="font-weight: 900; font-size: 1rem">{{ isEdit ? 'Edit Customer' : 'Daftarkan Customer' }}</h3>
          <button @click="showModal = false" style="background: none; border: none; cursor: pointer; font-size: 1.5rem">&times;</button>
        </div>
        <form @submit.prevent="submitForm">
          <div class="nb-modal-body" style="display: flex; flex-direction: column; gap: 1rem">
            <div>
              <label class="nb-label">Nama Lengkap *</label>
              <input v-model="form.name" type="text" class="nb-input" placeholder="Budi Santoso..." />
              <span v-if="form.errors.name" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.name }}</span>
            </div>

            <div>
              <label class="nb-label">Email *</label>
              <input v-model="form.email" type="email" class="nb-input" placeholder="budi@example.com" />
              <span v-if="form.errors.email" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.email }}</span>
            </div>

            <div>
              <label class="nb-label">No. Telepon *</label>
              <input v-model="form.phone" type="text" class="nb-input" placeholder="08xxxxxxxxxx" />
              <span v-if="form.errors.phone" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.phone }}</span>
            </div>

            <div>
              <label class="nb-label">NIK (No. KTP)</label>
              <input v-model="form.nik" type="text" class="nb-input" placeholder="3273xxxxxxxxxxxx" maxlength="16" />
              <span v-if="form.errors.nik" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.nik }}</span>
            </div>

            <div>
              <label class="nb-label">Alamat Lengkap</label>
              <textarea v-model="form.address" rows="2" class="nb-input" placeholder="Alamat lengkap customer..."></textarea>
            </div>
            
            <div>
              <label class="nb-label">{{ isEdit ? 'Ganti Password (Kosongkan jika tidak diubah)' : 'Password (Kosongkan untuk default: 12345678)' }}</label>
              <input v-model="form.password" type="password" class="nb-input" placeholder="Minimal 8 karakter..." />
              <span v-if="form.errors.password" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.password }}</span>
            </div>
          </div>
          <div class="nb-modal-footer">
            <button type="button" @click="showModal = false" class="nb-btn nb-btn-outline">Batal</button>
            <button type="submit" class="nb-btn nb-btn-primary" :disabled="form.processing">
              {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  customers: { type: Object, required: true },
  filters:   { type: Object, default: () => ({}) },
});

const localSearch = ref(props.filters.search ?? '');
const hasFilter = computed(() => !!localSearch.value);

let debounceTimer = null;
function debouncedSearch() {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(applyFilter, 350);
}

function applyFilter() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  router.get(`/${prefix}/customers`, {
    search: localSearch.value || undefined,
  }, { preserveState: true, replace: true });
}

function resetFilters() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  localSearch.value = '';
  router.get(`/${prefix}/customers`, {}, { preserveState: false });
}

// Modal handling
const showModal = ref(false);
const isEdit = ref(false);
const editingCustomerId = ref(null);

const form = useForm({
  name:     '',
  email:    '',
  phone:    '',
  nik:      '',
  address:  '',
  password: '',
});

function openAddModal() {
  isEdit.value = false;
  editingCustomerId.value = null;
  form.reset();
  form.clearErrors();
  showModal.value = true;
}

function openEditModal(customer) {
  isEdit.value = true;
  editingCustomerId.value = customer.id;
  form.clearErrors();
  form.name = customer.name;
  form.email = customer.email;
  form.phone = customer.phone;
  form.nik = customer.nik || '';
  form.address = customer.address || '';
  form.password = '';
  showModal.value = true;
}

function submitForm() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  if (isEdit.value) {
    form.put(`/${prefix}/customers/${editingCustomerId.value}`, {
      onSuccess: () => showModal.value = false
    });
  } else {
    form.post(`/${prefix}/customers`, {
      onSuccess: () => showModal.value = false
    });
  }
}

function confirmDelete(id) {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  if (confirm('Apakah Anda yakin ingin menghapus data customer ini? Seluruh riwayat booking customer tetap tersimpan.')) {
    router.delete(`/${prefix}/customers/${id}`);
  }
}

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' });
}
</script>
