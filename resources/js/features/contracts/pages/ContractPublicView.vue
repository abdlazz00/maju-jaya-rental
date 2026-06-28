<template>
  <GuestLayout :can-login="true" :can-register="false">
    <div style="max-width: 800px; margin: 0 auto; padding: 2rem 1.5rem">

      <!-- Header -->
      <div style="margin-bottom: 1.75rem">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.5rem">
          <div>
            <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #6b7280; margin-bottom: 0.25rem">
              {{ settings.company_name }} — Dokumen Resmi
            </p>
            <h1 style="font-size: 1.5rem; font-weight: 900; font-family: var(--font-mono)">{{ contract.contract_number }}</h1>
            <p style="font-size: 0.8rem; color: #6b7280; margin-top: 0.125rem">Booking Ref: {{ contract.booking?.booking_number }}</p>
          </div>
          <span class="nb-badge" :class="statusBadge(contract.status)">{{ statusLabel(contract.status) }}</span>
        </div>
        <p style="font-size: 0.8rem; color: #9ca3af">Diterbitkan pada {{ formatDate(contract.created_at) }}</p>
      </div>

      <!-- ── PIHAK-PIHAK ──────────────────────────────────── -->
      <div class="nb-card" style="margin-bottom: 1.25rem">
        <p class="nb-section-title" style="margin-bottom: 1rem">Pihak-Pihak Perjanjian</p>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem">
          <div>
            <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #9ca3af; margin-bottom: 0.375rem">Pihak I — Penyewa</p>
            <p style="font-weight: 800; font-size: 1rem; margin-bottom: 0.25rem">{{ contract.booking?.customer_name }}</p>
            <p style="font-size: 0.85rem; color: #374151">{{ contract.booking?.customer_phone }}</p>
            <p v-if="contract.booking?.customer_email" style="font-size: 0.85rem; color: #374151">{{ contract.booking?.customer_email }}</p>
          </div>
          <div>
            <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #9ca3af; margin-bottom: 0.375rem">Pihak II — Pengelola</p>
            <p style="font-weight: 800; font-size: 1rem; margin-bottom: 0.25rem">{{ settings.company_name }}</p>
            <p style="font-size: 0.85rem; color: #374151">{{ settings.company_phone }}</p>
            <p style="font-size: 0.85rem; color: #374151">{{ settings.company_address }}</p>
          </div>
        </div>
      </div>

      <!-- ── KENDARAAN ────────────────────────────────────── -->
      <div class="nb-card" style="margin-bottom: 1.25rem">
        <p class="nb-section-title" style="margin-bottom: 1rem">Data Kendaraan</p>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem">
          <div v-for="field in vehicleFields" :key="field.label">
            <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">{{ field.label }}</p>
            <p style="font-weight: 700; font-size: 0.9rem">{{ field.value }}</p>
          </div>
        </div>

        <!-- Vehicle Unit Photos (from vehicle catalog) -->
        <div v-if="contract.booking?.vehicle?.photos?.length" style="margin-top: 1.25rem; padding-top: 1.25rem; border-top: 2px solid #e5e7eb">
          <p style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #6b7280; margin-bottom: 0.75rem">Foto Unit Kendaraan</p>
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 0.75rem">
            <div v-for="(photo, i) in contract.booking.vehicle.photos" :key="i" style="border: 2px solid black; overflow: hidden; aspect-ratio: 4/3; background: #f3f4f6">
              <img :src="`/storage/${photo.photo_path}`" style="width: 100%; height: 100%; object-fit: cover" :alt="`Foto unit ${i + 1}`" />
            </div>
          </div>
        </div>
      </div>

      <!-- ── PERIODE & BIAYA ──────────────────────────────── -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem">
        <div class="nb-card">
          <p class="nb-section-title" style="margin-bottom: 1rem">Periode Sewa</p>
          <div style="display: flex; flex-direction: column; gap: 0.75rem">
            <div>
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Tanggal Mulai</p>
              <p style="font-weight: 700">{{ formatDate(contract.booking?.start_date) }}</p>
            </div>
            <div>
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Tanggal Selesai (Kontrak)</p>
              <p style="font-weight: 700">{{ formatDate(contract.agreed_return_date) }}</p>
            </div>
            <div v-if="contract.actual_return_date">
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Tanggal Dikembalikan</p>
              <p style="font-weight: 700">{{ formatDate(contract.actual_return_date) }}</p>
            </div>
            <div>
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Durasi</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ contract.booking?.total_days }} hari</p>
            </div>
          </div>
        </div>

        <div class="nb-card">
          <p class="nb-section-title" style="margin-bottom: 1rem">Rincian Biaya</p>
          <div style="display: flex; flex-direction: column; gap: 0.75rem">
            <div>
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Harga / Hari</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ formatRupiah(contract.booking?.price_per_day) }}</p>
            </div>
            <div>
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Total Biaya Sewa</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ formatRupiah(contract.booking?.total_price) }}</p>
            </div>
            <div>
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 0.125rem">Tarif Denda / Hari</p>
              <p style="font-weight: 700; font-family: var(--font-mono); color: #dc2626">{{ formatRupiah(contract.late_fee_per_day) }}</p>
            </div>
            <div v-if="contract.late_days > 0" style="padding-top: 0.5rem; border-top: 2px dashed #e5e7eb">
              <p style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #dc2626; margin-bottom: 0.125rem">Denda ({{ contract.late_days }} hari terlambat)</p>
              <p style="font-weight: 900; font-family: var(--font-mono); color: #dc2626">{{ formatRupiah(contract.total_late_fee) }}</p>
            </div>
          </div>

          <!-- Total -->
          <div style="margin-top: 1rem; padding: 0.75rem; background: var(--color-black); color: white">
            <p style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.1em; color: #9ca3af; margin-bottom: 0.25rem">Total Tagihan</p>
            <p style="font-size: 1.25rem; font-weight: 900; font-family: var(--font-mono); color: var(--color-yellow)">
              {{ formatRupiah(totalTagihan) }}
            </p>
          </div>
        </div>
      </div>

      <!-- ── FOTO PRE-HANDOVER ────────────────────────────── -->
      <div class="nb-card" style="margin-bottom: 1.25rem">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem">
          <p class="nb-section-title" style="margin-bottom: 0">Foto Unit Sebelum Diserahkan</p>
          <span style="font-size: 0.75rem; color: #9ca3af">{{ documents.pre_handover_photos?.length ?? 0 }} foto</span>
        </div>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 0.875rem">
          Kondisi kendaraan yang didokumentasikan sebelum unit diserahkan kepada penyewa.
        </p>
        <div v-if="documents.pre_handover_photos?.length" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 0.75rem">
          <a
            v-for="(pic, i) in documents.pre_handover_photos"
            :key="pic.id"
            :href="`/storage/${pic.file_path}`"
            target="_blank"
            style="border: 2px solid black; overflow: hidden; aspect-ratio: 4/3; background: #f3f4f6; display: block; position: relative"
          >
            <img :src="`/storage/${pic.file_path}`" style="width: 100%; height: 100%; object-fit: cover" :alt="`Pre-handover foto ${i + 1}`" />
            <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.5); color: white; font-size: 0.65rem; padding: 0.2rem 0.4rem; font-weight: 600">
              Sebelum Diserahkan #{{ i + 1 }}
            </div>
          </a>
        </div>
        <div v-else style="text-align: center; padding: 2rem 1rem; border: 2px dashed #e5e7eb; color: #9ca3af; font-size: 0.875rem">
          Foto pre-handover belum diunggah oleh admin.
        </div>
      </div>

      <!-- ── FOTO POST-RETURN ─────────────────────────────── -->
      <div class="nb-card" style="margin-bottom: 1.75rem">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem">
          <p class="nb-section-title" style="margin-bottom: 0">Foto Unit Setelah Dikembalikan</p>
          <span style="font-size: 0.75rem; color: #9ca3af">{{ documents.post_return_photos?.length ?? 0 }} foto</span>
        </div>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 0.875rem">
          Kondisi kendaraan yang didokumentasikan setelah unit dikembalikan oleh penyewa.
        </p>
        <div v-if="documents.post_return_photos?.length" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 0.75rem">
          <a
            v-for="(pic, i) in documents.post_return_photos"
            :key="pic.id"
            :href="`/storage/${pic.file_path}`"
            target="_blank"
            style="border: 2px solid black; overflow: hidden; aspect-ratio: 4/3; background: #f3f4f6; display: block; position: relative"
          >
            <img :src="`/storage/${pic.file_path}`" style="width: 100%; height: 100%; object-fit: cover" :alt="`Post-return foto ${i + 1}`" />
            <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.5); color: white; font-size: 0.65rem; padding: 0.2rem 0.4rem; font-weight: 600">
              Setelah Dikembalikan #{{ i + 1 }}
            </div>
          </a>
        </div>
        <div v-else style="text-align: center; padding: 2rem 1rem; border: 2px dashed #e5e7eb; color: #9ca3af; font-size: 0.875rem">
          <span v-if="contract.actual_return_date">Foto post-return belum diunggah oleh admin.</span>
          <span v-else>Kendaraan belum dikembalikan.</span>
        </div>
      </div>

      <!-- ── KETENTUAN ────────────────────────────────────── -->
      <div class="nb-card" style="margin-bottom: 1.25rem">
        <p class="nb-section-title" style="margin-bottom: 1rem">Ketentuan Perjanjian</p>
        <ol style="font-size: 0.85rem; color: #374151; line-height: 1.8; padding-left: 1.25rem">
          <li>Penyewa wajib mengembalikan kendaraan dalam kondisi baik sesuai tanggal yang disepakati.</li>
          <li>Keterlambatan pengembalian dikenakan denda sebesar <strong>{{ formatRupiah(contract.late_fee_per_day) }}/hari</strong>.</li>
          <li>Kerusakan akibat kelalaian menjadi tanggung jawab penyewa.</li>
          <li>Penyewa dilarang menyewakan kembali kendaraan kepada pihak lain.</li>
          <li>Penyewa wajib menggunakan kendaraan sesuai kapasitas dan peruntukan.</li>
          <li>Kontrak ini sah dan mengikat sejak ditandatangani kedua belah pihak.</li>
        </ol>
      </div>

      <!-- Footer note -->
      <div style="text-align: center; padding: 1rem; font-size: 0.75rem; color: #9ca3af">
        <p>Dokumen ini diterbitkan secara digital oleh <strong>{{ settings.company_name }}</strong>.</p>
        <p style="margin-top: 0.25rem">Nomor Kontrak: <strong>{{ contract.contract_number }}</strong></p>
        <p v-if="contract.signed_at" style="margin-top: 0.25rem">Ditandatangani pada {{ formatDate(contract.signed_at) }}</p>
      </div>

    </div>
  </GuestLayout>
</template>

<script setup>
import { computed } from 'vue';
import GuestLayout from '@/shared/layouts/GuestLayout.vue';

const props = defineProps({
  contract:  { type: Object, required: true },
  documents: { type: Object, default: () => ({}) },
  settings:  { type: Object, default: () => ({}) },
});

const vehicleFields = computed(() => {
  const v = props.contract.booking?.vehicle;
  if (!v) return [];
  return [
    { label: 'Merek / Model', value: `${v.brand} ${v.model}` },
    { label: 'Tahun',         value: v.year },
    { label: 'Warna',         value: v.color },
    { label: 'No. Plat',      value: v.license_plate },
    { label: 'Transmisi',     value: v.transmission === 'manual' ? 'Manual' : 'Otomatis' },
    { label: 'Kapasitas',     value: `${v.seat_capacity} penumpang` },
  ];
});

const totalTagihan = computed(() =>
  Number(props.contract.booking?.total_price ?? 0) + Number(props.contract.total_late_fee ?? 0)
);

const statusLabel = (s) => ({
  pending:   'Menunggu TTD',
  confirmed: 'Aktif / Berlaku',
  returned:  'Dikembalikan',
  closed:    'Selesai',
}[s] ?? s);

const statusBadge = (s) => ({
  pending:   'nb-badge-yellow',
  confirmed: 'nb-badge-blue',
  returned:  'nb-badge-orange',
  closed:    'nb-badge-green',
}[s] ?? 'nb-badge-gray');

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', {
    weekday: 'short', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta',
  });
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value ?? 0);
}
</script>
