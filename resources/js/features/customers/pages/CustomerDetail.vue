<template>
  <AdminLayout :title="`Detail Customer: ${customer.name}`" subtitle="Profil lengkap dan riwayat rental pelanggan" :breadcrumbs="breadcrumbs">
    <template #topbar-actions>
      <Link :href="`/${$page.props.auth.role_prefix}/customers`" class="nb-btn nb-btn-outline nb-btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
      </Link>
    </template>

    <div style="display: grid; grid-template-columns: 340px 1fr; gap: 1.5rem; align-items: start">
      <!-- Left Column: Customer Profile Card -->
      <div class="nb-card" style="background: white">
        <div style="display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 1.25rem; padding-bottom: 1.25rem; border-bottom: 2px solid black">
          <!-- Avatar Icon -->
          <div style="width: 4.5rem; height: 4.5rem; border-radius: 50%; background: var(--color-yellow); border: 3px solid black; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 2rem; box-shadow: var(--shadow-sm); margin-bottom: 0.75rem">
            {{ customer.name.charAt(0).toUpperCase() }}
          </div>
          <h3 style="font-weight: 900; font-size: 1.15rem">{{ customer.name }}</h3>
          <p style="font-size: 0.75rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em">Registered Customer</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.875rem">
          <div>
            <p class="nb-label">Email</p>
            <p style="font-weight: 700; font-size: 0.9rem">{{ customer.email }}</p>
          </div>
          <div>
            <p class="nb-label">No. Telepon</p>
            <p style="font-weight: 700; font-size: 0.9rem">{{ customer.phone || '-' }}</p>
          </div>
          <div>
            <p class="nb-label">NIK (No. KTP)</p>
            <p style="font-family: var(--font-mono); font-weight: 700; font-size: 0.85rem">{{ customer.nik || '-' }}</p>
          </div>
          <div>
            <p class="nb-label">Alamat</p>
            <p style="font-size: 0.85rem; color: #374151">{{ customer.address || '-' }}</p>
          </div>
          <div style="padding-top: 0.75rem; border-top: 1px dashed #ddd; display: flex; justify-content: space-between; font-size: 0.75rem; color: #6b7280">
            <span>Bergabung sejak:</span>
            <strong>{{ formatDate(customer.created_at) }}</strong>
          </div>
        </div>
      </div>

      <!-- Right Column: Booking History -->
      <div style="display: flex; flex-direction: column; gap: 1.25rem">
        <div class="nb-card" style="background: white">
          <p class="nb-section-title">Riwayat Penyewaan</p>

          <div class="nb-table-wrapper" style="margin-top: 1rem">
            <table class="nb-table">
              <thead>
                <tr>
                  <th>No. Booking</th>
                  <th>Kendaraan</th>
                  <th>Tanggal Sewa</th>
                  <th>Durasi</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th style="text-align: center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="!bookings.data?.length">
                  <td colspan="7" style="text-align: center; padding: 3rem 1rem; color: #9ca3af">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2.5rem; height: 2.5rem; margin: 0 auto 0.5rem; display: block">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Belum ada riwayat booking.
                  </td>
                </tr>
                <tr v-for="b in bookings.data" :key="b.id">
                  <td>
                    <span style="font-family: var(--font-mono); font-size: 0.8rem; font-weight: 700">{{ b.booking_number }}</span>
                  </td>
                  <td>
                    <p style="font-weight: 700; font-size: 0.85rem">{{ b.vehicle?.brand }} {{ b.vehicle?.model }}</p>
                    <p style="font-size: 0.7rem; color: #6b7280">{{ b.vehicle?.license_plate }}</p>
                  </td>
                  <td>
                    <div style="font-size: 0.8rem">
                      <p style="font-weight: 600">{{ formatDate(b.start_date) }}</p>
                      <p style="color: #6b7280">s/d {{ formatDate(b.end_date) }}</p>
                    </div>
                  </td>
                  <td>
                    <span style="font-family: var(--font-mono); font-weight: 700">{{ b.total_days }} hari</span>
                  </td>
                  <td>
                    <span style="font-family: var(--font-mono); font-weight: 800; font-size: 0.85rem">{{ formatRupiah(b.total_price) }}</span>
                  </td>
                  <td>
                    <span class="nb-badge" :class="statusBadge(b.status)">{{ statusLabel(b.status) }}</span>
                  </td>
                  <td style="text-align: center">
                    <Link :href="`/${$page.props.auth.role_prefix}/bookings/${b.id}`" class="nb-btn nb-btn-outline nb-btn-sm" style="padding: 0.25rem 0.5rem">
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
            <p style="font-size: 0.75rem; color: #6b7280; font-weight: 600">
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
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  customer: { type: Object, required: true },
  bookings: { type: Object, required: true },
});

const _prefix = usePage().props.auth?.role_prefix || 'admin';
const breadcrumbs = [
  { label: 'Dashboard', href: `/${_prefix}/dashboard` },
  { label: 'Customer', href: `/${_prefix}/customers` },
  { label: props.customer.name },
];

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
