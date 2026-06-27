<template>
  <AdminLayout :title="isEdit ? 'Edit Kendaraan' : 'Tambah Kendaraan'" :breadcrumbs="breadcrumbs">
    <div style="max-width: 48rem">
      <form @submit.prevent="submit">
        <!-- Informasi Dasar -->
        <div class="nb-card mb-5">
          <p class="nb-section-title mb-4">Data Kendaraan</p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
              <label class="nb-label">Merek *</label>
              <input v-model="form.brand" class="nb-input" placeholder="Toyota, Honda, ..." />
              <span v-if="form.errors.brand" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.brand }}</span>
            </div>

            <div>
              <label class="nb-label">Model *</label>
              <input v-model="form.model" class="nb-input" placeholder="Avanza, Brio, ..." />
              <span v-if="form.errors.model" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.model }}</span>
            </div>

            <div>
              <label class="nb-label">Tahun *</label>
              <input v-model="form.year" type="number" class="nb-input" placeholder="2022" />
              <span v-if="form.errors.year" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.year }}</span>
            </div>

            <div>
              <label class="nb-label">Nomor Polisi *</label>
              <input v-model="form.license_plate" class="nb-input" placeholder="B 1234 ABC" style="text-transform: uppercase" />
              <span v-if="form.errors.license_plate" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.license_plate }}</span>
            </div>

            <div>
              <label class="nb-label">Warna *</label>
              <input v-model="form.color" class="nb-input" placeholder="Putih" />
            </div>

            <div>
              <label class="nb-label">Transmisi *</label>
              <select v-model="form.transmission" class="nb-input">
                <option value="">Pilih transmisi</option>
                <option value="manual">Manual</option>
                <option value="automatic">Automatic</option>
              </select>
              <span v-if="form.errors.transmission" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.transmission }}</span>
            </div>

            <div>
              <label class="nb-label">Kapasitas Kursi *</label>
              <input v-model="form.seat_capacity" type="number" min="1" max="50" class="nb-input" placeholder="7" />
            </div>

            <div>
              <label class="nb-label">Bahan Bakar *</label>
              <select v-model="form.fuel_type" class="nb-input">
                <option value="">Pilih bahan bakar</option>
                <option value="gasoline">Bensin</option>
                <option value="diesel">Solar</option>
                <option value="electric">Listrik</option>
                <option value="hybrid">Hybrid</option>
              </select>
            </div>

            <div>
              <label class="nb-label">Harga / Hari (Rp) *</label>
              <input v-model="form.price_per_day" type="number" min="0" class="nb-input" placeholder="350000" />
              <span v-if="form.errors.price_per_day" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700">{{ form.errors.price_per_day }}</span>
            </div>

            <div>
              <label class="nb-label">Kapasitas Bagasi (liter)</label>
              <input v-model="form.luggage_capacity" type="number" min="0" class="nb-input" placeholder="200" />
            </div>

          </div>
        </div>

        <!-- Dokumen Kendaraan -->
        <div class="nb-card mb-5">
          <p class="nb-section-title mb-4">Data Dokumen Kendaraan</p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="nb-label">VIN / Nomor Rangka</label>
              <input v-model="form.vin" class="nb-input" />
            </div>
            <div>
              <label class="nb-label">Nomor Mesin</label>
              <input v-model="form.engine_number" class="nb-input" />
            </div>
            <div>
              <label class="nb-label">Nomor STNK</label>
              <input v-model="form.stnk_number" class="nb-input" />
            </div>
            <div>
              <label class="nb-label">Tanggal STNK Habis</label>
              <input v-model="form.stnk_expired_date" type="date" class="nb-input" />
            </div>
          </div>
        </div>

        <!-- Deskripsi -->
        <div class="nb-card mb-5">
          <label class="nb-label">Deskripsi Kendaraan</label>
          <textarea
            v-model="form.description"
            rows="4"
            class="nb-input mt-2"
            placeholder="Kondisi, fitur unggulan, catatan, dll..."
          />
        </div>

        <!-- Foto Upload -->
        <div class="nb-card mb-5">
          <VehiclePhotoUpload
            v-model="newPhotos"
            :existing-photos="existingPhotos"
            :max-photos="5"
            @delete-photo="onDeletePhoto"
          />
          <span v-if="form.errors.photos" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.5rem">
            {{ form.errors.photos }}
          </span>
        </div>

        <!-- Actions -->
        <div class="flex gap-3">
          <button type="submit" :disabled="form.processing" class="nb-btn nb-btn-primary nb-btn-lg">
            {{ form.processing ? 'Menyimpan...' : (isEdit ? 'Simpan Perubahan' : 'Tambah Kendaraan') }}
          </button>
          <Link
            :href="isEdit ? `/${$page.props.auth.role_prefix}/vehicles/${vehicle.id}` : `/${$page.props.auth.role_prefix}/vehicles`"
            class="nb-btn nb-btn-outline nb-btn-lg"
          >
            Batal
          </Link>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';
import VehiclePhotoUpload from '../components/VehiclePhotoUpload.vue';

const props = defineProps({
  vehicle: { type: Object, default: null },
});

const isEdit = computed(() => !!props.vehicle?.id);
const existingPhotos = ref(props.vehicle?.photos ?? []);

const page = usePage();
const _prefix = page.props.auth?.role_prefix || 'admin';
const breadcrumbs = computed(() => [
  { label: 'Dashboard', href: `/${_prefix}/dashboard` },
  { label: 'Kendaraan', href: `/${_prefix}/vehicles` },
  { label: isEdit.value ? 'Edit Kendaraan' : 'Tambah Kendaraan' },
]);

const form = useForm({
  brand:             props.vehicle?.brand ?? '',
  model:             props.vehicle?.model ?? '',
  year:              props.vehicle?.year ?? new Date().getFullYear(),
  license_plate:     props.vehicle?.license_plate ?? '',
  color:             props.vehicle?.color ?? '',
  transmission:      props.vehicle?.transmission ?? '',
  seat_capacity:     props.vehicle?.seat_capacity ?? '',
  fuel_type:         props.vehicle?.fuel_type ?? '',
  luggage_capacity:  props.vehicle?.luggage_capacity ?? '',
  vin:               props.vehicle?.vin ?? '',
  engine_number:     props.vehicle?.engine_number ?? '',
  stnk_number:       props.vehicle?.stnk_number ?? '',
  stnk_expired_date: props.vehicle?.stnk_expired_date ?? '',
  price_per_day:     props.vehicle?.price_per_day ?? '',
  description:       props.vehicle?.description ?? '',
  photos:            [],
});

const newPhotos = ref([]);

function submit() {
  const prefix = usePage().props.auth.role_prefix || 'admin';
  const photos = [...newPhotos.value];

  if (isEdit.value) {
    form.transform(data => ({ ...data, photos, _method: 'PUT' }))
        .post(`/${prefix}/vehicles/${props.vehicle.id}`, { forceFormData: true });
  } else {
    form.transform(data => ({ ...data, photos }))
        .post(`/${prefix}/vehicles`, { forceFormData: true });
  }
}

function onDeletePhoto(photo) {
  if (!confirm('Hapus foto ini?')) return;
  const prefix = usePage().props.auth.role_prefix || 'admin';
  router.delete(`/${prefix}/vehicles/photos/${photo.id}`, {
    onSuccess: () => {
      existingPhotos.value = existingPhotos.value.filter(p => p.id !== photo.id);
    },
  });
}
</script>
