<template>
  <AdminLayout title="Pengaturan Sistem" subtitle="Konfigurasi identitas operasional perusahaan" :breadcrumbs="breadcrumbs">
    <div style="max-width: 36rem">
      <form @submit.prevent="submit" class="nb-card" style="background: white">
        <p class="nb-section-title" style="margin-bottom: 1.25rem">Identitas Perusahaan</p>

        <div style="display: flex; flex-direction: column; gap: 1rem">
          <!-- Logo preview & Uploader -->
          <div>
            <label class="nb-label">Logo Perusahaan</label>
            <div style="display: flex; gap: 1rem; align-items: center; margin-top: 0.5rem; margin-bottom: 0.75rem">
              <div style="width: 5rem; height: 5rem; border: 2px solid black; display: flex; align-items: center; justify-content: center; background: #fafafa; overflow: hidden; flex-shrink: 0">
                <img v-if="logoPreview || settings.company_logo" :src="logoPreview || `/storage/${settings.company_logo}`" style="width: 100%; height: 100%; object-fit: contain" />
                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9ca3af" style="width: 2.25rem; height: 2.25rem">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
              </div>
              <div style="flex: 1">
                <input type="file" ref="logoInputRef" @change="handleLogoChange" style="display: none" accept=".jpg,.jpeg,.png" />
                <button type="button" @click="$refs.logoInputRef.click()" class="nb-btn nb-btn-outline nb-btn-sm">
                  Pilih Logo Baru
                </button>
                <p style="font-size: 0.7rem; color: #6b7280; margin-top: 0.25rem">Format: JPG, PNG. Maks: 5MB.</p>
              </div>
            </div>
            <span v-if="form.errors.company_logo" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.company_logo }}</span>
          </div>

          <!-- Company Name -->
          <div>
            <label class="nb-label">Nama Perusahaan *</label>
            <input v-model="form.company_name" type="text" class="nb-input" />
            <span v-if="form.errors.company_name" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.company_name }}</span>
          </div>

          <!-- Phone -->
          <div>
            <label class="nb-label">No. Telepon Konten *</label>
            <input v-model="form.company_phone" type="text" class="nb-input" />
            <span v-if="form.errors.company_phone" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.company_phone }}</span>
          </div>

          <!-- Address -->
          <div>
            <label class="nb-label">Alamat Lengkap *</label>
            <textarea v-model="form.company_address" rows="3" class="nb-input"></textarea>
            <span v-if="form.errors.company_address" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.company_address }}</span>
          </div>

          <!-- Late Fee -->
          <div>
            <label class="nb-label">Tarif Denda Keterlambatan / Hari (Rupiah) *</label>
            <input v-model="form.late_fee_per_day" type="number" class="nb-input" style="font-family: var(--font-mono)" />
            <span v-if="form.errors.late_fee_per_day" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.late_fee_per_day }}</span>
          </div>

          <!-- DP Percentage -->
          <div>
            <label class="nb-label">Persentase Uang Muka / DP (%) *</label>
            <input v-model="form.dp_percentage" type="number" min="0" max="100" step="1" class="nb-input" style="font-family: var(--font-mono)" />
            <p style="font-size: 0.7rem; color: #6b7280; margin-top: 0.25rem">Persentase DP dari total biaya sewa. Default: 50%</p>
            <span v-if="form.errors.dp_percentage" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ form.errors.dp_percentage }}</span>
          </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 1.5rem">
          <button type="submit" class="nb-btn nb-btn-primary nb-btn-lg" :disabled="form.processing">
            {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  settings: { type: Object, required: true },
});

const _prefix = usePage().props.auth?.role_prefix || 'owner';
const breadcrumbs = [
  { label: 'Dashboard', href: `/${_prefix}/dashboard` },
  { label: 'Pengaturan' },
];

const form = useForm({
  company_name:     props.settings.company_name ?? '',
  company_address:  props.settings.company_address ?? '',
  company_phone:    props.settings.company_phone ?? '',
  late_fee_per_day: props.settings.late_fee_per_day ?? 0,
  dp_percentage:    props.settings.dp_percentage ?? 50,
  company_logo:     null,
});

const logoPreview = ref(null);

function handleLogoChange(event) {
  const file = event.target.files[0];
  if (file) {
    form.company_logo = file;
    logoPreview.value = URL.createObjectURL(file);
  }
}

function submit() {
  // Use post to handle file uploads properly since PUT has issues with files in Laravel multipart/form-data
  form.post('/owner/settings', {
    preserveScroll: true,
  });
}
</script>
