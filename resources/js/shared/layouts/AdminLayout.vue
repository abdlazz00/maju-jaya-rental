<template>
  <div class="app-layout">
    <!-- Sidebar (fixed) -->
    <aside
      class="nb-sidebar"
      :style="{
        width: collapsed ? '64px' : '260px',
        transition: 'width 0.25s ease',
      }"
    >
      <!-- Logo / Brand -->
      <div
        class="flex items-center"
        :style="{
          padding: collapsed ? '1.25rem 0' : '1.25rem',
          justifyContent: collapsed ? 'center' : 'flex-start',
          borderBottom: '3px solid rgba(255,255,255,0.12)',
          transition: 'padding 0.25s ease',
        }"
      >
        <div
          class="flex items-center justify-center font-black text-black flex-shrink-0"
          style="width: 2.25rem; height: 2.25rem; background: #facc15; border: 2px solid white; font-size: 0.8rem"
        >
          MJ
        </div>
        <div
          v-show="!collapsed"
          style="margin-left: 0.75rem; overflow: hidden; white-space: nowrap"
        >
          <p class="font-black text-white" style="font-size: 0.875rem; line-height: 1.25">Maju Jaya</p>
          <p class="text-gray-400 uppercase tracking-wider" style="font-size: 0.625rem">Rental</p>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto overflow-x-hidden" style="padding: 1rem 0">
        <div
          v-show="!collapsed"
          class="text-gray-500 font-bold uppercase tracking-widest"
          style="font-size: 0.625rem; padding: 0 1rem 0.75rem"
        >
          Menu Utama
        </div>

        <Link
          v-for="item in navItems"
          :key="item.href"
          :href="item.href"
          class="nb-nav-item"
          :class="{ active: isActive(item.href) }"
          :title="collapsed ? item.label : ''"
          :style="collapsed ? 'justify-content: center; padding: 0.75rem 0' : ''"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2"
            stroke="currentColor"
            style="width: 18px; height: 18px; flex-shrink: 0"
            v-html="item.icon"
          />
          <span
            v-show="!collapsed"
            style="white-space: nowrap; overflow: hidden"
          >{{ item.label }}</span>
        </Link>

        <!-- Owner-only section -->
        <template v-if="isOwner">
          <div
            v-show="!collapsed"
            class="text-gray-500 font-bold uppercase tracking-widest"
            style="font-size: 0.625rem; padding: 1.25rem 1rem 0.75rem"
          >
            Owner Only
          </div>
          <div v-show="collapsed" style="border-top: 1px solid rgba(255,255,255,0.1); margin: 0.5rem 0" />
          <Link
            v-for="item in ownerItems"
            :key="item.href"
            :href="item.href"
            class="nb-nav-item"
            :class="{ active: isActive(item.href) }"
            :title="collapsed ? item.label : ''"
            :style="collapsed ? 'justify-content: center; padding: 0.75rem 0' : ''"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="2"
              stroke="currentColor"
              style="width: 18px; height: 18px; flex-shrink: 0"
              v-html="item.icon"
            />
            <span
              v-show="!collapsed"
              style="white-space: nowrap; overflow: hidden"
            >{{ item.label }}</span>
          </Link>
        </template>
      </nav>

      <!-- Collapse toggle -->
      <button
        @click="toggleCollapse"
        :title="collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
        style="
          display: flex; align-items: center; justify-content: center;
          width: 100%; padding: 0.625rem;
          background: rgba(255,255,255,0.05);
          border: none; border-top: 1px solid rgba(255,255,255,0.1);
          cursor: pointer; color: #9ca3af;
          transition: background 0.15s;
        "
        @mouseenter="e => e.currentTarget.style.background = 'rgba(255,255,255,0.1)'"
        @mouseleave="e => e.currentTarget.style.background = 'rgba(255,255,255,0.05)'"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="2"
          stroke="currentColor"
          style="width: 16px; height: 16px; transition: transform 0.25s"
          :style="{ transform: collapsed ? 'rotate(180deg)' : 'rotate(0deg)' }"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
        </svg>
        <span v-show="!collapsed" style="font-size: 0.7rem; margin-left: 0.5rem; color: #9ca3af">Ciutkan</span>
      </button>
    </aside>

    <!-- Main Content -->
    <div
      class="nb-main-content"
      :style="{
        marginLeft: collapsed ? '64px' : '260px',
        transition: 'margin-left 0.25s ease',
      }"
    >
      <!-- Topbar -->
      <header class="nb-topbar">
        <!-- Left: breadcrumbs + title -->
        <div>
          <nav
            v-if="breadcrumbs.length"
            style="display: flex; align-items: center; gap: 0.375rem; margin-bottom: 0.2rem; flex-wrap: wrap"
          >
            <template v-for="(crumb, i) in breadcrumbs" :key="i">
              <Link
                v-if="crumb.href"
                :href="crumb.href"
                style="font-size: 0.68rem; font-weight: 700; color: #9ca3af; text-decoration: none; text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.15s"
                @mouseenter="e => e.currentTarget.style.color = '#111'"
                @mouseleave="e => e.currentTarget.style.color = '#9ca3af'"
              >{{ crumb.label }}</Link>
              <span
                v-else
                style="font-size: 0.68rem; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.05em"
              >{{ crumb.label }}</span>
              <span
                v-if="i < breadcrumbs.length - 1"
                style="font-size: 0.65rem; color: #d1d5db; user-select: none"
              >/</span>
            </template>
          </nav>
          <h2 class="font-black text-black" style="font-size: 1.1rem">{{ title }}</h2>
          <p v-if="subtitle" class="text-gray-500" style="font-size: 0.75rem">{{ subtitle }}</p>
        </div>

        <!-- Right: actions + notifications + user -->
        <div style="display: flex; align-items: center; gap: 0.75rem">
          <slot name="topbar-actions" />
          <NotificationBell />

          <!-- User info -->
          <div style="display: flex; align-items: center; gap: 0.625rem; padding-left: 0.75rem; border-left: 2px solid #e5e7eb">
            <div
              class="flex items-center justify-center font-black text-black flex-shrink-0"
              style="width: 2.1rem; height: 2.1rem; border-radius: 50%; background: #facc15; border: 2px solid black; font-size: 0.8rem"
            >
              {{ userInitial }}
            </div>
            <div style="min-width: 0; display: none" class="sm:block">
              <p
                class="font-bold text-black"
                style="font-size: 0.78rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px; line-height: 1.2"
              >{{ $page.props.auth.user?.name }}</p>
              <p class="text-gray-400 capitalize" style="font-size: 0.62rem">{{ userRole }}</p>
            </div>
            <button
              @click="logout"
              title="Keluar"
              style="
                display: flex; align-items: center; justify-content: center; gap: 0.3rem;
                padding: 0.375rem 0.625rem;
                background: #dc2626; border: 2px solid black; color: white;
                font-weight: 700; font-size: 0.68rem; cursor: pointer;
                box-shadow: 2px 2px 0 black; text-transform: uppercase; letter-spacing: 0.05em;
                transition: all 0.1s; flex-shrink: 0;
              "
              @mouseenter="e => { e.currentTarget.style.boxShadow = 'none'; e.currentTarget.style.transform = 'translate(2px,2px)' }"
              @mouseleave="e => { e.currentTarget.style.boxShadow = '2px 2px 0 black'; e.currentTarget.style.transform = '' }"
            >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 13px; height: 13px; flex-shrink: 0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              <span>Keluar</span>
            </button>
          </div>
        </div>
      </header>

      <!-- Flash messages -->
      <div
        v-if="$page.props.flash?.success"
        class="nb-alert nb-alert-success animate-slide-in"
        style="margin: 1rem 1.5rem 0; display: flex; align-items: center; gap: 0.5rem"
      >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; flex-shrink: 0; color: #16a34a">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        {{ $page.props.flash.success }}
      </div>
      <div
        v-if="$page.props.flash?.error"
        class="nb-alert nb-alert-danger animate-slide-in"
        style="margin: 1rem 1.5rem 0; display: flex; align-items: center; gap: 0.5rem"
      >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; flex-shrink: 0; color: #dc2626">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        {{ $page.props.flash.error }}
      </div>

      <!-- Page Content -->
      <main class="nb-page-content">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import NotificationBell from '@/shared/components/NotificationBell.vue';

defineProps({
  title:       { type: String, default: 'Admin Panel' },
  subtitle:    { type: String, default: '' },
  breadcrumbs: { type: Array,  default: () => [] },
});

// Collapse state persisted to localStorage
const collapsed = ref(
  typeof localStorage !== 'undefined'
    ? localStorage.getItem('sidebar_collapsed') === 'true'
    : false
);

function toggleCollapse() {
  collapsed.value = !collapsed.value;
  if (typeof localStorage !== 'undefined') {
    localStorage.setItem('sidebar_collapsed', String(collapsed.value));
  }
}

const page      = usePage();
const userRole  = computed(() => page.props.auth?.role ?? 'admin');
const isOwner   = computed(() => userRole.value === 'owner');
const userInitial = computed(() => {
  const name = page.props.auth?.user?.name ?? '';
  return name.charAt(0).toUpperCase() || 'U';
});

// SVG icon paths (stroke only, Heroicons outline style)
const icons = {
  dashboard: '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />',
  vehicle:   '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h8l1-1zm0 0h2.586a1 1 0 00.707-.293l3.414-3.414a1 1 0 00.293-.707V9a1 1 0 00-1-1h-6v8z" />',
  booking:   '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />',
  contract:  '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />',
  customer:  '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />',
  staff:     '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />',
  settings:  '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />',
};

const navItems = computed(() => {
  const prefix = page.props.auth?.role_prefix || 'admin';
  return [
    { label: 'Dashboard',  icon: icons.dashboard, href: `/${prefix}/dashboard` },
    { label: 'Kendaraan',  icon: icons.vehicle,   href: `/${prefix}/vehicles` },
    { label: 'Booking',    icon: icons.booking,   href: `/${prefix}/bookings` },
    { label: 'Kontrak',    icon: icons.contract,  href: `/${prefix}/contracts` },
    { label: 'Customer',   icon: icons.customer,  href: `/${prefix}/customers` },
  ];
});

const ownerItems = [
  { label: 'Staff',        icon: icons.staff,    href: '/owner/staff' },
  { label: 'Pengaturan',   icon: icons.settings, href: '/owner/settings' },
];

function isActive(href) {
  if (typeof window === 'undefined') return false;
  const path = window.location.pathname;
  return path === href || path.startsWith(href + '/');
}

function logout() {
  router.post('/logout');
}
</script>
