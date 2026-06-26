<template>
  <div
    class="nb-card"
    style="padding: 0; overflow: hidden; display: flex; flex-direction: column; cursor: pointer; transition: box-shadow 0.1s ease, transform 0.1s ease"
    @mouseenter="hovered = true"
    @mouseleave="hovered = false"
    :style="{
      boxShadow: hovered ? 'var(--shadow-hover)' : 'var(--shadow-md)',
      transform: hovered ? 'translate(3px,3px)' : '',
    }"
  >
    <!-- Photo -->
    <div style="position: relative; background: #f3f4f6; height: 11rem; overflow: hidden">
      <img
        v-if="vehicle.photos?.length"
        :src="`/storage/${vehicle.photos[0].photo_path}`"
        :alt="`${vehicle.brand} ${vehicle.model}`"
        style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease"
        :style="{ transform: hovered ? 'scale(1.04)' : 'scale(1)' }"
      />
      <div
        v-else
        style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e5e7eb"
      >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9ca3af" style="width: 3.5rem; height: 3.5rem">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />
        </svg>
      </div>

      <!-- Status Badge -->
      <div style="position: absolute; top: 0.625rem; left: 0.625rem">
        <span
          class="nb-badge"
          :class="statusBadgeClass"
          style="font-size: 0.625rem"
        >{{ statusLabel }}</span>
      </div>

      <!-- Year badge -->
      <div style="position: absolute; top: 0.625rem; right: 0.625rem">
        <span style="background: rgba(0,0,0,0.75); color: white; font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.5rem; border-radius: 3px; font-family: var(--font-mono)">
          {{ vehicle.year }}
        </span>
      </div>
    </div>

    <!-- Content -->
    <div style="padding: 1rem; flex: 1; display: flex; flex-direction: column">
      <!-- Brand + Model -->
      <div style="margin-bottom: 0.75rem">
        <h3 style="font-weight: 800; font-size: 1rem; line-height: 1.2; margin-bottom: 0.125rem">
          {{ vehicle.brand }} {{ vehicle.model }}
        </h3>
        <p style="color: #6b7280; font-size: 0.75rem">{{ vehicle.color }}</p>
      </div>

      <!-- Specs row -->
      <div style="display: flex; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap">
        <!-- Transmission -->
        <div style="display: flex; align-items: center; gap: 0.3rem; font-size: 0.75rem; font-weight: 600; color: #374151">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px; color: #6b7280">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          {{ vehicle.transmission === 'manual' ? 'Manual' : 'Matic' }}
        </div>

        <!-- Seats -->
        <div style="display: flex; align-items: center; gap: 0.3rem; font-size: 0.75rem; font-weight: 600; color: #374151">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px; color: #6b7280">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          {{ vehicle.seat_capacity }} Kursi
        </div>

        <!-- Fuel -->
        <div style="display: flex; align-items: center; gap: 0.3rem; font-size: 0.75rem; font-weight: 600; color: #374151">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px; color: #6b7280">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
          {{ fuelLabel }}
        </div>
      </div>

      <!-- Price + CTA -->
      <div style="margin-top: auto; padding-top: 0.75rem; border-top: 2px solid #e5e7eb; display: flex; align-items: center; justify-content: space-between">
        <div>
          <p style="font-size: 0.625rem; color: #9ca3af; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em">Mulai dari</p>
          <p style="font-size: 1.1rem; font-weight: 900; font-family: var(--font-mono); color: var(--color-black)">
            {{ formatRupiah(vehicle.price_per_day) }}
          </p>
          <p style="font-size: 0.625rem; color: #9ca3af; font-weight: 600">/ hari</p>
        </div>
        <button
          v-if="vehicle.status === 'available'"
          @click.stop="$emit('book', vehicle)"
          class="nb-btn nb-btn-primary nb-btn-sm"
        >
          Pesan
        </button>
        <span v-else class="nb-badge nb-badge-gray" style="font-size: 0.625rem">Tidak tersedia</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  vehicle: { type: Object, required: true },
});

defineEmits(['book']);

const hovered = ref(false);

const statusLabel = computed(() => ({
  available:   'Tersedia',
  rented:      'Disewa',
  maintenance: 'Perawatan',
}[props.vehicle.status] ?? props.vehicle.status));

const statusBadgeClass = computed(() => ({
  'nb-badge-green':  props.vehicle.status === 'available',
  'nb-badge-orange': props.vehicle.status === 'rented',
  'nb-badge-gray':   props.vehicle.status === 'maintenance',
}));

const fuelLabel = computed(() => ({
  gasoline: 'Bensin',
  diesel:   'Solar',
  electric: 'Listrik',
  hybrid:   'Hybrid',
}[props.vehicle.fuel_type] ?? props.vehicle.fuel_type));

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>
