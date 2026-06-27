<template>
  <AdminLayout :title="isEdit ? 'Edit Staff' : 'Tambah Staff'" subtitle="Formulir pengelolaan staff administratif" :breadcrumbs="breadcrumbs">
    <div style="max-width: 32rem">
      <form @submit.prevent="submit" class="nb-card" style="background: white">
        <p class="nb-section-title" style="margin-bottom: 1.25rem">Informasi Staff</p>

        <div style="display: flex; flex-direction: column; gap: 1rem">
          <!-- Name -->
          <div>
            <label class="nb-label">Nama Lengkap *</label>
            <input v-model="form.name" type="text" class="nb-input" placeholder="Masukkan nama lengkap..." />
            <span v-if="form.errors.name" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.name }}</span>
          </div>

          <!-- Email -->
          <div>
            <label class="nb-label">Email *</label>
            <input v-model="form.email" type="email" class="nb-input" placeholder="staff@example.com" />
            <span v-if="form.errors.email" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.email }}</span>
          </div>

          <!-- Phone -->
          <div>
            <label class="nb-label">No. Telepon</label>
            <input v-model="form.phone" type="text" class="nb-input" placeholder="08xxxxxxxxxx" />
            <span v-if="form.errors.phone" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.phone }}</span>
          </div>

          <!-- Address -->
          <div>
            <label class="nb-label">Alamat</label>
            <textarea v-model="form.address" rows="2" class="nb-input" placeholder="Alamat lengkap staff..."></textarea>
            <span v-if="form.errors.address" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.address }}</span>
          </div>

          <!-- Password -->
          <div>
            <label class="nb-label">{{ isEdit ? 'Ganti Password (Kosongkan jika tidak diubah)' : 'Password *' }}</label>
            <input v-model="form.password" type="password" class="nb-input" placeholder="Minimal 8 karakter..." />
            <span v-if="form.errors.password" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.password }}</span>
          </div>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; justify-content: flex-end">
          <Link href="/owner/staff" class="nb-btn nb-btn-outline">Batal</Link>
          <button type="submit" class="nb-btn nb-btn-primary" :disabled="form.processing">
            {{ form.processing ? 'Menyimpan...' : 'Simpan Staff' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  staff: { type: Object, default: null },
});

const isEdit = computed(() => !!props.staff);

const _prefix = usePage().props.auth?.role_prefix || 'owner';
const breadcrumbs = computed(() => [
  { label: 'Dashboard', href: `/${_prefix}/dashboard` },
  { label: 'Staff', href: `/${_prefix}/staff` },
  { label: isEdit.value ? 'Edit Staff' : 'Tambah Staff' },
]);

const form = useForm({
  name:     props.staff?.name ?? '',
  email:    props.staff?.email ?? '',
  phone:    props.staff?.phone ?? '',
  address:  props.staff?.address ?? '',
  password: '',
});

function submit() {
  if (isEdit.value) {
    form.put(`/owner/staff/${props.staff.id}`);
  } else {
    form.post('/owner/staff');
  }
}
</script>
