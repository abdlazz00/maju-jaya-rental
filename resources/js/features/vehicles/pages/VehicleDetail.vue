<template>
  <AdminLayout :title="`${vehicle.brand} ${vehicle.model}`" :subtitle="vehicle.license_plate" :breadcrumbs="breadcrumbs">
    <template #topbar-actions>
      <div class="flex gap-2">
        <Link :href="`/${$page.props.auth.role_prefix}/vehicles/${vehicle.id}/edit`" class="nb-btn nb-btn-dark">
          ✏️ Edit
        </Link>
        <button @click="showDeleteModal = true" class="nb-btn nb-btn-danger">
          🗑 Hapus
        </button>
      </div>
    </template>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

      <!-- Left: Photo carousel -->
      <div class="lg:col-span-2 space-y-3">
        <div class="nb-card" style="padding: 0; overflow: hidden">
          <!-- Has photos -->
          <div v-if="vehicle.photos.length" class="relative">
            <img
              :src="`/storage/${vehicle.photos[activePhoto].photo_path}`"
              style="width: 100%; height: 22rem; object-fit: cover"
              :alt="`Foto ${activePhoto + 1}`"
            />
            <!-- Dot indicators -->
            <div
              class="absolute"
              style="bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.4); display: flex; justify-content: center; gap: 0.5rem; padding: 0.75rem"
            >
              <button
                v-for="(_, idx) in vehicle.photos"
                :key="idx"
                @click="activePhoto = idx"
                style="width: 0.75rem; height: 0.75rem; border-radius: 50%; border: 2px solid white; cursor: pointer; transition: background 0.2s"
                :style="{ background: idx === activePhoto ? 'var(--color-yellow)' : 'rgba(255,255,255,0.4)' }"
              />
            </div>
            <!-- Prev/Next arrows -->
            <button
              v-if="vehicle.photos.length > 1"
              @click="prevPhoto"
              style="
                position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%);
                width: 2.5rem; height: 2.5rem;
                background: white; border: 2px solid black;
                display: flex; align-items: center; justify-content: center;
                font-weight: 900; cursor: pointer; box-shadow: var(--shadow-sm)
              "
            >←</button>
            <button
              v-if="vehicle.photos.length > 1"
              @click="nextPhoto"
              style="
                position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%);
                width: 2.5rem; height: 2.5rem;
                background: white; border: 2px solid black;
                display: flex; align-items: center; justify-content: center;
                font-weight: 900; cursor: pointer; box-shadow: var(--shadow-sm)
              "
            >→</button>
          </div>

          <!-- No photos -->
          <div
            v-else
            style="height: 16rem; display: flex; align-items: center; justify-content: center; background: #f9fafb"
          >
            <div style="text-align: center">
              <p style="font-size: 3.5rem; margin-bottom: 0.5rem">🚗</p>
              <p class="font-bold" style="color: #9ca3af">Belum ada foto</p>
              <Link :href="`/${$page.props.auth.role_prefix}/vehicles/${vehicle.id}/edit`" class="nb-btn nb-btn-primary nb-btn-sm" style="margin-top: 0.75rem">
                Upload Foto
              </Link>
            </div>
          </div>
        </div>

        <!-- Thumbnail strip -->
        <div v-if="vehicle.photos.length > 1" class="flex gap-2 flex-wrap">
          <img
            v-for="(photo, idx) in vehicle.photos"
            :key="photo.id"
            :src="`/storage/${photo.photo_path}`"
            @click="activePhoto = idx"
            style="width: 5rem; height: 5rem; object-fit: cover; cursor: pointer; transition: all 0.15s"
            :style="{
              border: idx === activePhoto ? '3px solid black' : '3px solid transparent',
              opacity: idx === activePhoto ? 1 : 0.55,
            }"
          />
        </div>

        <!-- Description -->
        <div v-if="vehicle.description" class="nb-card">
          <p class="nb-section-title mb-3">Deskripsi</p>
          <p style="color: #374151; line-height: 1.7">{{ vehicle.description }}</p>
        </div>
      </div>

      <!-- Right: Info Panel -->
      <div class="space-y-4">

        <!-- Status card -->
        <div class="nb-card">
          <p class="nb-section-title mb-3">Status Kendaraan</p>
          <div class="flex items-center justify-between mb-4">
            <span class="nb-badge" style="font-size: 0.8rem; padding: 0.375rem 0.875rem" :class="statusBadgeClass(vehicle.status)">
              {{ statusLabel(vehicle.status) }}
            </span>
          </div>
          <div v-if="vehicle.status !== 'rented'" class="flex gap-2">
            <button
              v-if="vehicle.status !== 'available'"
              @click="setStatus('available')"
              class="nb-btn nb-btn-success nb-btn-sm"
              style="flex: 1; justify-content: center"
            >
              ✅ Tersedia
            </button>
            <button
              v-if="vehicle.status !== 'maintenance'"
              @click="setStatus('maintenance')"
              class="nb-btn nb-btn-sm"
              style="flex: 1; justify-content: center; background: #6b7280; color: white"
            >
              🔧 Maintenance
            </button>
          </div>
          <p v-else style="font-size: 0.75rem; color: #6b7280">
            Status tidak bisa diubah saat kendaraan sedang disewa.
          </p>
        </div>

        <!-- Specs -->
        <div class="nb-card">
          <p class="nb-section-title mb-3">Spesifikasi</p>
          <dl class="space-y-2" style="font-size: 0.875rem">
            <div v-for="spec in specs" :key="spec.label" class="flex justify-between" style="padding-bottom: 0.5rem; border-bottom: 1px dashed #e5e7eb">
              <dt style="font-weight: 600; color: #6b7280">{{ spec.label }}</dt>
              <dd :class="spec.class ?? ''" style="font-weight: 600">{{ spec.value }}</dd>
            </div>
            <div class="flex justify-between" style="padding-top: 0.25rem">
              <dt style="font-weight: 800; color: var(--color-black)">Harga/Hari</dt>
              <dd style="font-weight: 900; font-size: 1.1rem; font-family: var(--font-mono)">{{ formatRupiah(vehicle.price_per_day) }}</dd>
            </div>
          </dl>
        </div>

        <!-- Document Info -->
        <div v-if="vehicle.stnk_number || vehicle.vin || vehicle.engine_number" class="nb-card">
          <p class="nb-section-title mb-3">Dokumen</p>
          <dl class="space-y-2" style="font-size: 0.875rem">
            <div v-if="vehicle.vin" class="flex justify-between">
              <dt style="font-weight: 600; color: #6b7280">VIN</dt>
              <dd style="font-family: var(--font-mono)">{{ vehicle.vin }}</dd>
            </div>
            <div v-if="vehicle.engine_number" class="flex justify-between">
              <dt style="font-weight: 600; color: #6b7280">Nomor Mesin</dt>
              <dd style="font-family: var(--font-mono)">{{ vehicle.engine_number }}</dd>
            </div>
            <div v-if="vehicle.stnk_number" class="flex justify-between">
              <dt style="font-weight: 600; color: #6b7280">STNK</dt>
              <dd style="font-family: var(--font-mono)">{{ vehicle.stnk_number }}</dd>
            </div>
            <div v-if="vehicle.stnk_expired_date" class="flex justify-between">
              <dt style="font-weight: 600; color: #6b7280">STNK Habis</dt>
              <dd :style="{ color: isStnkExpired ? 'var(--color-red)' : 'inherit', fontWeight: 600 }">
                {{ formatDate(vehicle.stnk_expired_date) }}
                <span v-if="isStnkExpired"> ⚠️</span>
              </dd>
            </div>
          </dl>
        </div>

      </div>
    </div>

    <!-- Delete Confirm Modal -->
    <div v-if="showDeleteModal" class="nb-modal-overlay" @click.self="showDeleteModal = false">
      <div class="nb-modal animate-bounce-in">
        <div class="nb-modal-header">
          <h3 class="font-black" style="font-size: 1.1rem">Hapus Kendaraan?</h3>
          <button @click="showDeleteModal = false" style="font-size: 1.5rem; line-height: 1; background: none; border: none; cursor: pointer">&times;</button>
        </div>
        <div class="nb-modal-body">
          <p>Yakin hapus <strong>{{ vehicle.brand }} {{ vehicle.model }}</strong> ({{ vehicle.license_plate }})?</p>
        </div>
        <div class="nb-modal-footer">
          <button @click="showDeleteModal = false" class="nb-btn nb-btn-outline">Batal</button>
          <button @click="doDelete" class="nb-btn nb-btn-danger">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const page = usePage();
const prefix = page.props.auth.role_prefix || 'admin';

const props = defineProps({
  vehicle: Object,
});

const activePhoto    = ref(0);
const showDeleteModal = ref(false);

const breadcrumbs = computed(() => [
  { label: 'Dashboard', href: `/${prefix}/dashboard` },
  { label: 'Kendaraan', href: `/${prefix}/vehicles` },
  { label: props.vehicle ? `${props.vehicle.brand} ${props.vehicle.model}` : 'Detail' },
]);

function prevPhoto() {
  activePhoto.value = (activePhoto.value - 1 + props.vehicle.photos.length) % props.vehicle.photos.length;
}

function nextPhoto() {
  activePhoto.value = (activePhoto.value + 1) % props.vehicle.photos.length;
}

// Status
function statusLabel(status) {
  return { available: 'Tersedia', rented: 'Disewa', maintenance: 'Maintenance' }[status] ?? status;
}

function statusBadgeClass(status) {
  return {
    'nb-badge-green':  status === 'available',
    'nb-badge-orange': status === 'rented',
    'nb-badge-gray':   status === 'maintenance',
  };
}

function setStatus(status) {
  router.patch(`/${prefix}/vehicles/${props.vehicle.id}/status`, { status });
}

// Specs table
const fuelMap = { gasoline: 'Bensin', diesel: 'Solar', electric: 'Listrik', hybrid: 'Hybrid' };
const specs = computed(() => [
  { label: 'Merek',      value: props.vehicle.brand },
  { label: 'Model',      value: props.vehicle.model },
  { label: 'Tahun',      value: props.vehicle.year },
  { label: 'Nopol',      value: props.vehicle.license_plate },
  { label: 'Warna',      value: props.vehicle.color },
  { label: 'Transmisi',  value: props.vehicle.transmission === 'manual' ? 'Manual' : 'Automatic' },
  { label: 'Kursi',      value: `${props.vehicle.seat_capacity} orang` },
  { label: 'BBM',        value: fuelMap[props.vehicle.fuel_type] ?? props.vehicle.fuel_type },
]);

// Format helpers
function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}

function formatDate(date) {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', {
    day: '2-digit', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta',
  });
}

const isStnkExpired = computed(() =>
  props.vehicle.stnk_expired_date && new Date(props.vehicle.stnk_expired_date) < new Date()
);

function doDelete() {
  router.delete(`/${prefix}/vehicles/${props.vehicle.id}`);
}
</script>
