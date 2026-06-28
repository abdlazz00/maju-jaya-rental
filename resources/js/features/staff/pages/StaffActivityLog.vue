<template>
  <AdminLayout :title="`Log Aktivitas: ${staff.name}`" :subtitle="`Audit logs untuk staff ${staff.email}`" :breadcrumbs="breadcrumbs">
    <template #topbar-actions>
      <Link href="/owner/staff" class="nb-btn nb-btn-outline nb-btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Staff
      </Link>
    </template>

    <!-- Table -->
    <div class="nb-table-wrapper">
      <table class="nb-table">
        <thead>
          <tr>
            <th style="width: 200px">Aksi</th>
            <th>Deskripsi</th>
            <th style="width: 150px">IP Address</th>
            <th style="width: 200px">Waktu</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="!logs.data?.length">
            <td colspan="4" style="text-align: center; padding: 3rem 1rem; color: #9ca3af">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 3rem; height: 3rem; margin: 0 auto 0.5rem; display: block">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 2.24A9.019 9.019 0 0112 15.75c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
              </svg>
              Belum ada log aktivitas tercatat.
            </td>
          </tr>
          <tr v-for="log in logs.data" :key="log.id">
            <td>
              <span class="nb-badge nb-badge-black" style="font-family: var(--font-mono); font-size: 0.75rem">
                {{ log.action }}
              </span>
            </td>
            <td>{{ log.description || '-' }}</td>
            <td>
              <span style="font-family: var(--font-mono); font-size: 0.8rem; color: #4b5563">{{ log.ip_address || '-' }}</span>
            </td>
            <td>
              <span style="font-size: 0.8rem; font-weight: 600">{{ formatDateTime(log.created_at) }}</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div
      v-if="logs.last_page > 1"
      style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem"
    >
      <p style="font-size: 0.8rem; color: #6b7280; font-weight: 600">
        Menampilkan {{ logs.from }}–{{ logs.to }} dari {{ logs.total }} entri
      </p>
      <div style="display: flex; gap: 0.375rem">
        <Link
          v-for="link in logs.links"
          :key="link.label"
          :href="link.url ?? '#'"
          :class="['nb-btn nb-btn-sm', link.active ? 'nb-btn-primary' : 'nb-btn-outline', !link.url ? 'opacity-40 cursor-not-allowed' : '']"
          v-html="link.label"
          :style="!link.url ? 'pointer-events: none' : ''"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const props = defineProps({
  staff: { type: Object, required: true },
  logs:  { type: Object, required: true },
});

const _prefix = usePage().props.auth?.role_prefix || 'owner';
const breadcrumbs = [
  { label: 'Dashboard', href: `/${_prefix}/dashboard` },
  { label: 'Staff', href: `/${_prefix}/staff` },
  { label: props.staff.name, href: `/${_prefix}/staff/${props.staff.id}` },
  { label: 'Log Aktivitas' },
];

function formatDateTime(d) {
  if (!d) return '-';
  const dateObj = new Date(d);
  return dateObj.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' }) + ' ' +
         dateObj.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' });
}
</script>
