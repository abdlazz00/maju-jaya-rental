<template>
  <div style="position: relative" ref="bellRef">
    <!-- Bell Icon Trigger -->
    <button 
      @click="isOpen = !isOpen"
      class="nb-btn nb-btn-outline nb-btn-sm"
      style="padding: 0.5rem; position: relative; display: flex; align-items: center; justify-content: center"
      title="Notifikasi"
    >
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px">
        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a9.04 9.04 0 01-1.636 1.018m7.5-7.5v.75m-.75-3.75v3.75m0 0v5.25m0-5.25L14.75 3.5m0 0L10.25 8m4.5-4.5v3.75m-6.75 9.75h10.5m-10.5 0a3 3 0 01-3-3V11.25m3 5.25v-5.25m0 5.25A3 3 0 009 19.5h6a3 3 0 003-3.75M9 15V11.25m0 3.75a3 3 0 01-3-3V7.5a3 3 0 013-3h6a3 3 0 013 3v3.75m-9 0h9" />
      </svg>
      <!-- Unread Count Badge -->
      <span 
        v-if="unreadCount > 0"
        style="
          position: absolute; 
          top: -5px; 
          right: -5px; 
          background: var(--color-red); 
          color: white; 
          font-size: 0.65rem; 
          font-weight: 900; 
          font-family: var(--font-mono);
          width: 16px; 
          height: 16px; 
          border-radius: 50%; 
          border: 1.5px solid black;
          display: flex; 
          align-items: center; 
          justify-content: center;
          box-shadow: 1px 1px 0 black;
        "
      >
        {{ unreadCount }}
      </span>
    </button>

    <!-- Dropdown Content Overlay -->
    <div 
      v-if="isOpen"
      class="nb-card"
      style="
        position: absolute; 
        top: calc(100% + 8px); 
        right: 0; 
        width: 320px; 
        background: white; 
        z-index: 50; 
        padding: 0;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
      "
    >
      <!-- Header -->
      <div style="padding: 0.875rem; border-bottom: 2px solid black; background: #fafafa; display: flex; justify-content: space-between; align-items: center">
        <span style="font-weight: 900; font-size: 0.85rem; text-transform: uppercase">Notifikasi</span>
        <button 
          v-if="unreadCount > 0"
          @click="markAllAsRead"
          style="background: none; border: none; font-size: 0.7rem; font-weight: 700; color: var(--color-blue); cursor: pointer; text-decoration: underline"
        >
          Tandai semua dibaca
        </button>
      </div>

      <!-- Notification List -->
      <div style="max-height: 280px; overflow-y: auto">
        <div 
          v-for="item in notifications" 
          :key="item.id" 
          style="
            padding: 0.875rem; 
            border-bottom: 2px solid #efefef; 
            display: flex; 
            flex-direction: column; 
            gap: 0.25rem; 
            position: relative;
            background: white;
          "
        >
          <!-- Individual mark as read dot -->
          <button 
            @click="markAsRead(item.id)"
            title="Tandai dibaca"
            style="
              position: absolute; 
              top: 0.875rem; 
              right: 0.875rem; 
              width: 10px; 
              height: 10px; 
              border-radius: 50%; 
              background: var(--color-blue); 
              border: 1px solid black; 
              cursor: pointer
            "
          ></button>

          <p style="font-weight: 800; font-size: 0.8rem; color: black; padding-right: 1.25rem">
            {{ item.data.title || 'Pemberitahuan' }}
          </p>
          <p style="font-size: 0.75rem; color: #4b5563; line-height: 1.4">
            {{ item.data.message }}
          </p>
          <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.25rem">
            <span style="font-size: 0.65rem; color: #9ca3af; font-weight: 600">{{ item.created_at }}</span>
            <Link 
              v-if="item.data.url"
              :href="item.data.url" 
              @click="isOpen = false"
              style="font-size: 0.7rem; font-weight: 800; text-decoration: underline; color: black"
            >
              Lihat Detail
            </Link>
          </div>
        </div>

        <div v-if="!notifications.length" style="padding: 2rem 1rem; text-align: center; color: #9ca3af">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem; height: 2rem; margin: 0 auto 0.5rem; display: block">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a9.04 9.04 0 01-1.636 1.018m7.5-7.5v.75m-.75-3.75v3.75m0 0v5.25m0-5.25L14.75 3.5m0 0L10.25 8m4.5-4.5v3.75m-6.75 9.75h10.5m-10.5 0a3 3 0 01-3-3V11.25m3 5.25v-5.25m0 5.25A3 3 0 009 19.5h6a3 3 0 003-3.75M9 15V11.25m0 3.75a3 3 0 01-3-3V7.5a3 3 0 013-3h6a3 3 0 013 3v3.75m-9 0h9" />
          </svg>
          <span style="font-size: 0.8rem">Tidak ada notifikasi baru</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();
const isOpen = ref(false);
const bellRef = ref(null);

const notifications = computed(() => page.props.notifications || []);
const unreadCount = computed(() => page.props.unread_notifications_count || 0);

function markAsRead(id) {
  router.patch(`/notifications/${id}/read`, {}, {
    preserveScroll: true,
  });
}

function markAllAsRead() {
  router.post('/notifications/read-all', {}, {
    preserveScroll: true,
  });
}

// Click outside handler to close dropdown
function clickOutside(e) {
  if (bellRef.value && !bellRef.value.contains(e.target)) {
    isOpen.value = false;
  }
}

onMounted(() => {
  document.addEventListener('click', clickOutside);

  // Reverb/Echo listener
  const userId = page.props.auth?.user?.id;
  if (userId && window.Echo) {
    window.Echo.private(`App.Models.User.${userId}`)
      .notification(() => {
        router.reload({ only: ['notifications', 'unread_notifications_count'] });
      });
  }
});

onUnmounted(() => {
  document.removeEventListener('click', clickOutside);
});
</script>
