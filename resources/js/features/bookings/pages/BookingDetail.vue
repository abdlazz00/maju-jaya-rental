<template>
  <AdminLayout
    :title="`Booking ${booking.booking_number}`"
    :subtitle="booking.customer_name"
    :breadcrumbs="breadcrumbs"
  >
    <template #topbar-actions>
      <Link :href="`/${$page.props.auth.role_prefix}/bookings`" class="nb-btn nb-btn-outline nb-btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
      </Link>
    </template>

    <div style="display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; align-items: start">

      <!-- ─── Left: Booking Info ──────────────────────────── -->
      <div style="display: flex; flex-direction: column; gap: 1.25rem">

        <!-- Booking Meta -->
        <div class="nb-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem">
            <div>
              <p style="font-family: var(--font-mono); font-size: 1.1rem; font-weight: 900">{{ booking.booking_number }}</p>
              <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.125rem">Dibuat {{ formatDate(booking.created_at) }}</p>
            </div>
            <span class="nb-badge" :class="statusBadge(booking.status)">{{ statusLabel(booking.status) }}</span>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem">
            <div>
              <p class="nb-label" style="margin-bottom: 0.25rem">Tanggal Mulai</p>
              <p style="font-weight: 700">{{ formatDate(booking.start_date) }}</p>
            </div>
            <div>
              <p class="nb-label" style="margin-bottom: 0.25rem">Tanggal Selesai</p>
              <p style="font-weight: 700">{{ formatDate(booking.end_date) }}</p>
            </div>
            <div>
              <p class="nb-label" style="margin-bottom: 0.25rem">Durasi</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ booking.total_days }} hari</p>
            </div>
            <div>
              <p class="nb-label" style="margin-bottom: 0.25rem">Total Harga</p>
              <p style="font-weight: 900; font-family: var(--font-mono); font-size: 1.1rem">{{ formatRupiah(booking.total_price) }}</p>
            </div>
            <div v-if="booking.booked_by_admin" style="grid-column: 1 / -1">
              <span class="nb-badge nb-badge-purple">Walk-in Admin</span>
              <span style="font-size: 0.75rem; color: #6b7280; margin-left: 0.5rem">oleh {{ booking.admin?.name }}</span>
            </div>
          </div>

          <div v-if="booking.notes" style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #e5e7eb">
            <p class="nb-label">Catatan</p>
            <p style="font-size: 0.875rem; color: #374151; margin-top: 0.25rem">{{ booking.notes }}</p>
          </div>
        </div>

        <!-- Vehicle Info -->
        <div class="nb-card">
          <p class="nb-section-title">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />
            </svg>
            Kendaraan
          </p>
          <div style="display: flex; gap: 1rem; align-items: center; margin-top: 0.75rem">
            <div style="width: 5rem; height: 4rem; background: #f3f4f6; border: 2px solid black; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden">
              <img
                v-if="booking.vehicle?.photos?.length"
                :src="`/storage/${booking.vehicle.photos[0].photo_path}`"
                style="width: 100%; height: 100%; object-fit: cover"
              />
              <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9ca3af" style="width: 2rem; height: 2rem">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div>
              <p style="font-weight: 800; font-size: 1rem">{{ booking.vehicle?.brand }} {{ booking.vehicle?.model }}</p>
              <p style="color: #6b7280; font-size: 0.75rem">{{ booking.vehicle?.year }} · {{ booking.vehicle?.color }} · {{ booking.vehicle?.license_plate }}</p>
              <p style="font-family: var(--font-mono); font-weight: 700; color: var(--color-black); margin-top: 0.25rem">{{ formatRupiah(booking.price_per_day) }}/hari</p>
            </div>
          </div>
        </div>

        <!-- Customer Info -->
        <div class="nb-card">
          <p class="nb-section-title">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Data Customer
          </p>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-top: 0.75rem">
            <div>
              <p class="nb-label">Nama</p>
              <p style="font-weight: 700; font-size: 0.9rem">{{ booking.customer_name }}</p>
            </div>
            <div>
              <p class="nb-label">Telepon</p>
              <p style="font-weight: 700; font-size: 0.9rem">{{ booking.customer_phone }}</p>
            </div>
            <div v-if="booking.customer_email">
              <p class="nb-label">Email</p>
              <p style="font-size: 0.9rem">{{ booking.customer_email }}</p>
            </div>
            <div v-if="booking.customer_nik">
              <p class="nb-label">NIK</p>
              <p style="font-family: var(--font-mono); font-size: 0.875rem">{{ booking.customer_nik }}</p>
            </div>
            <div v-if="booking.customer_address" style="grid-column: 1 / -1">
              <p class="nb-label">Alamat</p>
              <p style="font-size: 0.875rem">{{ booking.customer_address }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- ─── Right: Status Control + Contract ──────────── -->
      <div style="display: flex; flex-direction: column; gap: 1.25rem">

        <!-- Status Control Panel -->
        <div class="nb-card">
          <p class="nb-section-title" style="margin-bottom: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Ubah Status
          </p>

          <!-- Status flow indicator -->
          <div style="display: flex; align-items: center; gap: 0.375rem; margin-bottom: 1rem; flex-wrap: wrap">
            <span v-for="(s, idx) in statusFlow" :key="s.value" style="display: flex; align-items: center; gap: 0.375rem">
              <span class="nb-badge" :class="booking.status === s.value ? statusBadge(s.value) : 'nb-badge-gray'" style="font-size: 0.6rem; opacity: booking.status === s.value ? 1 : 0.5">{{ s.label }}</span>
              <svg v-if="idx < statusFlow.length - 1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#9ca3af" style="width: 12px; height: 12px; flex-shrink: 0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </span>
          </div>

          <!-- Action buttons based on current status -->
          <div v-if="booking.status === 'confirmed'" style="display: flex; flex-direction: column; gap: 0.625rem">
            <button @click="changeStatus('active')" class="nb-btn nb-btn-primary" style="width: 100%; justify-content: center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Aktifkan (Kendaraan Diambil)
            </button>
            <button @click="confirmCancel" class="nb-btn nb-btn-danger" style="width: 100%; justify-content: center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Batalkan Booking
            </button>
          </div>

          <div v-else-if="booking.status === 'active'" style="display: flex; flex-direction: column; gap: 0.625rem">
            <button @click="changeStatus('completed')" class="nb-btn nb-btn-success" style="width: 100%; justify-content: center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Selesaikan (Kendaraan Dikembalikan)
            </button>
            <button @click="confirmCancel" class="nb-btn nb-btn-danger" style="width: 100%; justify-content: center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Batalkan Booking
            </button>
          </div>

          <div v-else class="nb-alert nb-alert-info" style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.5rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; color: #2563eb; flex-shrink: 0">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Booking sudah {{ statusLabel(booking.status) }}. Tidak ada tindakan yang bisa dilakukan.
          </div>
        </div>

        <!-- Contract Info -->
        <div class="nb-card">
          <p class="nb-section-title" style="margin-bottom: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; display: inline; margin-right: 0.4rem; vertical-align: -2px">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Kontrak
          </p>

          <div v-if="booking.contract">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem">
              <div>
                <p style="font-family: var(--font-mono); font-weight: 900; font-size: 0.9rem">{{ booking.contract.contract_number }}</p>
                <span class="nb-badge" :class="contractBadge(booking.contract.status)" style="margin-top: 0.25rem">{{ contractStatusLabel(booking.contract.status) }}</span>
              </div>
            </div>
            <div style="font-size: 0.8rem; color: #6b7280; display: flex; flex-direction: column; gap: 0.25rem">
              <p>Tgl. Kembali: <strong style="color: black">{{ formatDate(booking.contract.agreed_return_date) }}</strong></p>
              <p v-if="booking.contract.late_fee_per_day > 0">
                Denda/hari: <strong style="color: black">{{ formatRupiah(booking.contract.late_fee_per_day) }}</strong>
              </p>
            </div>
          </div>
          <div v-else class="nb-alert nb-alert-warning" style="font-size: 0.8rem">
            Kontrak belum diterbitkan.
          </div>
        </div>

        <!-- Cancel Confirm Modal -->
        <div v-if="showCancelModal" class="nb-modal-overlay" @click.self="showCancelModal = false">
          <div class="nb-modal animate-bounce-in">
            <div class="nb-modal-header">
              <h3 style="font-weight: 900; font-size: 1rem; color: var(--color-red)">Batalkan Booking?</h3>
              <button @click="showCancelModal = false" style="background: none; border: none; cursor: pointer; font-size: 1.5rem">&times;</button>
            </div>
            <div class="nb-modal-body">
              <p style="font-size: 0.875rem; color: #374151">
                Booking <strong>{{ booking.booking_number }}</strong> akan dibatalkan.
                Kendaraan akan dibebaskan kembali menjadi tersedia. Tindakan ini tidak bisa dibatalkan.
              </p>
            </div>
            <div class="nb-modal-footer">
              <button @click="showCancelModal = false" class="nb-btn nb-btn-outline">Kembali</button>
              <button @click="changeStatus('cancelled')" class="nb-btn nb-btn-danger">Ya, Batalkan</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  booking: { type: Object, required: true },
});

const page = usePage();
const prefix = page.props.auth.role_prefix || 'admin';

const breadcrumbs = computed(() => [
  { label: 'Dashboard', href: `/${prefix}/dashboard` },
  { label: 'Booking', href: `/${prefix}/bookings` },
  { label: props.booking.booking_number },
]);

const showCancelModal = ref(false);
const statusFlow = [
  { value: 'confirmed', label: 'Confirmed' },
  { value: 'active',    label: 'Active' },
  { value: 'completed', label: 'Completed' },
];

function changeStatus(status) {
  showCancelModal.value = false;
  router.patch(`/${prefix}/bookings/${props.booking.id}/status`, { status });
}

function confirmCancel() {
  showCancelModal.value = true;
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

const contractStatusLabel = (s) => ({
  pending:   'Pending',
  active:    'Aktif',
  completed: 'Selesai',
  terminated:'Dihentikan',
}[s] ?? s);

const contractBadge = (s) => ({
  pending:    'nb-badge-yellow',
  active:     'nb-badge-blue',
  completed:  'nb-badge-green',
  terminated: 'nb-badge-red',
}[s] ?? 'nb-badge-gray');

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' });
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>
