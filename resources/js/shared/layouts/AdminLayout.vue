<template>
  <div class="app-layout">
    <!-- Sidebar -->
    <aside class="nb-sidebar">
      <!-- Logo / Brand -->
      <div class="p-5" style="border-bottom: 3px solid rgba(255,255,255,0.15)">
        <div class="flex items-center gap-3">
          <div
            class="w-9 h-9 flex items-center justify-center font-black text-black text-sm"
            style="background: var(--color-yellow); border: 2px solid white"
          >
            MJ
          </div>
          <div>
            <p class="font-black text-white text-sm leading-tight">Maju Jaya</p>
            <p class="text-gray-400 uppercase tracking-wider" style="font-size: 10px">Rental</p>
          </div>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 py-4 overflow-y-auto">
        <div class="px-4 mb-3">
          <p class="font-bold text-gray-500 uppercase tracking-widest" style="font-size: 10px">Menu Utama</p>
        </div>

        <Link
          v-for="item in navItems"
          :key="item.href"
          :href="item.href"
          class="nb-nav-item"
          :class="{ active: isActive(item.href) }"
        >
          <span style="font-size: 18px">{{ item.icon }}</span>
          <span>{{ item.label }}</span>
        </Link>

        <!-- Owner-only section -->
        <template v-if="isOwner">
          <div class="px-4 mt-5 mb-3">
            <p class="font-bold text-gray-500 uppercase tracking-widest" style="font-size: 10px">Owner Only</p>
          </div>
          <Link
            v-for="item in ownerItems"
            :key="item.href"
            :href="item.href"
            class="nb-nav-item"
            :class="{ active: isActive(item.href) }"
          >
            <span style="font-size: 18px">{{ item.icon }}</span>
            <span>{{ item.label }}</span>
          </Link>
        </template>
      </nav>

      <!-- User info & Logout -->
      <div class="p-4" style="border-top: 3px solid rgba(255,255,255,0.15)">
        <div class="flex items-center gap-3 mb-3">
          <div
            class="w-9 h-9 rounded-full flex items-center justify-center font-black text-black text-sm"
            style="background: var(--color-yellow); border: 2px solid white; flex-shrink: 0"
          >
            {{ userInitial }}
          </div>
          <div style="min-width: 0">
            <p class="font-bold text-white text-sm" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap">
              {{ $page.props.auth.user?.name }}
            </p>
            <p class="text-gray-400 capitalize" style="font-size: 10px">{{ userRole }}</p>
          </div>
        </div>
        <button
          @click="logout"
          class="nb-btn nb-btn-danger nb-btn-sm"
          style="width: 100%; justify-content: center"
        >
          ⬅ Keluar
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="nb-main-content">
      <!-- Topbar -->
      <header class="nb-topbar">
        <div>
          <h2 class="font-black text-black" style="font-size: 1.1rem">{{ title }}</h2>
          <p v-if="subtitle" class="text-gray-500" style="font-size: 0.75rem">{{ subtitle }}</p>
        </div>
        <slot name="topbar-actions" />
      </header>

      <!-- Flash messages -->
      <div v-if="$page.props.flash?.success" class="nb-alert nb-alert-success animate-slide-in" style="margin: 1rem 1.5rem 0; display: flex; align-items: center; gap: 0.5rem">
        <span>✅</span> {{ $page.props.flash.success }}
      </div>
      <div v-if="$page.props.flash?.error" class="nb-alert nb-alert-danger animate-slide-in" style="margin: 1rem 1.5rem 0; display: flex; align-items: center; gap: 0.5rem">
        <span>❌</span> {{ $page.props.flash.error }}
      </div>

      <!-- Page Content -->
      <main class="nb-page-content">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
  title: { type: String, default: 'Admin Panel' },
  subtitle: { type: String, default: '' },
});

const page = usePage();
const userRole = computed(() => page.props.auth?.role ?? 'admin');
const isOwner = computed(() => userRole.value === 'owner');
const userInitial = computed(() => {
  const name = page.props.auth?.user?.name ?? '';
  return name.charAt(0).toUpperCase() || 'U';
});

const navItems = [
  { label: 'Dashboard', icon: '📊', href: '/admin/dashboard' },
  { label: 'Kendaraan', icon: '🚗', href: '/admin/vehicles' },
  { label: 'Booking', icon: '📋', href: '/admin/bookings' },
  { label: 'Kontrak', icon: '📄', href: '/admin/contracts' },
  { label: 'Customer', icon: '👤', href: '/admin/customers' },
];

const ownerItems = [
  { label: 'Staff', icon: '👥', href: '/owner/staff' },
  { label: 'Pengaturan', icon: '⚙️', href: '/owner/settings' },
];

function isActive(href) {
  if (typeof window === 'undefined') return false;
  return window.location.pathname.startsWith(href);
}

function logout() {
  router.post('/logout');
}
</script>
