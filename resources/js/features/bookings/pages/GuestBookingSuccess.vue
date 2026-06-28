<template>
  <GuestLayout :can-login="true" :can-register="true">
    <div style="max-width: 600px; margin: 0 auto; padding: 3rem 1.5rem; text-align: center">

      <!-- Success Icon -->
      <div style="width: 5rem; height: 5rem; background: var(--color-yellow); border: 4px solid black; box-shadow: var(--shadow-md); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="black" style="width: 2.5rem; height: 2.5rem">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
      </div>

      <h1 style="font-size: 1.75rem; font-weight: 900; margin-bottom: 0.5rem">Pemesanan Berhasil!</h1>
      <p style="color: #6b7280; margin-bottom: 2rem">Tim kami akan segera menghubungi Anda melalui WhatsApp untuk konfirmasi.</p>

      <!-- Booking Detail Card -->
      <div class="nb-card" style="text-align: left; margin-bottom: 1.5rem">
        <div style="background: var(--color-black); margin: -1.25rem -1.25rem 1.25rem; padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between">
          <span style="color: #9ca3af; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em">Nomor Booking</span>
          <span style="font-weight: 900; font-family: var(--font-mono); font-size: 1.1rem; color: var(--color-yellow)">{{ booking.booking_number }}</span>
        </div>

        <!-- Vehicle -->
        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 2px solid #e5e7eb">
          <p style="font-size: 0.75rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem">Kendaraan</p>
          <p style="font-weight: 800; font-size: 1.05rem">{{ booking.vehicle?.brand }} {{ booking.vehicle?.model }}</p>
          <p style="color: #6b7280; font-size: 0.875rem">{{ booking.vehicle?.license_plate }}</p>
        </div>

        <!-- Dates -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 2px solid #e5e7eb">
          <div>
            <p style="font-size: 0.75rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem">Mulai Sewa</p>
            <p style="font-weight: 700">{{ formatDate(booking.start_date) }}</p>
          </div>
          <div>
            <p style="font-size: 0.75rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem">Selesai Sewa</p>
            <p style="font-weight: 700">{{ formatDate(booking.end_date) }}</p>
          </div>
        </div>

        <!-- Customer -->
        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 2px solid #e5e7eb">
          <p style="font-size: 0.75rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem">Pemesan</p>
          <p style="font-weight: 700">{{ booking.customer_name }}</p>
          <p style="color: #6b7280; font-size: 0.875rem">{{ booking.customer_phone }}</p>
          <p v-if="booking.customer_email" style="color: #6b7280; font-size: 0.875rem">{{ booking.customer_email }}</p>
        </div>

        <!-- Total -->
        <div style="display: flex; align-items: center; justify-content: space-between">
          <div>
            <p style="font-size: 0.75rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.125rem">Total Pembayaran</p>
            <p style="font-weight: 900; font-family: var(--font-mono); font-size: 1.25rem">{{ formatRupiah(booking.total_price) }}</p>
            <p style="font-size: 0.75rem; color: #9ca3af">{{ booking.total_days }} hari × {{ formatRupiah(booking.price_per_day) }}</p>
          </div>
          <span class="nb-badge nb-badge-green">Terkonfirmasi</span>
        </div>
      </div>

      <!-- Info box -->
      <div class="nb-alert nb-alert-success" style="text-align: left; margin-bottom: 1.5rem; font-size: 0.875rem; line-height: 1.7">
        <strong>Langkah selanjutnya:</strong><br>
        Tim Maju Jaya Rental akan menghubungi Anda di nomor <strong>{{ booking.customer_phone }}</strong> untuk koordinasi pengambilan kendaraan.
        Simpan nomor booking Anda sebagai referensi.
      </div>

      <!-- Actions -->
      <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap">
        <a href="/" class="nb-btn nb-btn-outline">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
          </svg>
          Kembali ke Beranda
        </a>
        <a href="/book" class="nb-btn nb-btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          Pesan Lagi
        </a>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/shared/layouts/GuestLayout.vue';

const props = defineProps({
  booking: { type: Object, required: true },
});

function formatDate(dateStr) {
  if (!dateStr) return '-';
  return new Date(dateStr).toLocaleDateString('id-ID', {
    weekday: 'short', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta',
  });
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>
