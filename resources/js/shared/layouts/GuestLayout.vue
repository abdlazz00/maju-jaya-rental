<template>
  <div style="min-height: 100vh; display: flex; flex-direction: column; background: var(--color-bg)">
    <!-- Sticky Navbar -->
    <header
      style="
        position: sticky; top: 0; z-index: 40;
        background: var(--color-black);
        border-bottom: 3px solid var(--color-yellow);
      "
    >
      <div
        style="
          max-width: 1200px; margin: 0 auto;
          padding: 0 1.5rem;
          display: flex; align-items: center; justify-content: space-between;
          height: 64px;
        "
      >
        <!-- Logo -->
        <Link href="/" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none">
          <div
            style="
              width: 2.25rem; height: 2.25rem;
              background: var(--color-yellow); border: 2px solid white;
              display: flex; align-items: center; justify-content: center;
              font-weight: 900; color: black; font-size: 0.75rem;
            "
          >MJ</div>
          <div>
            <p style="font-weight: 900; color: white; font-size: 0.9rem; line-height: 1.2">Maju Jaya</p>
            <p style="color: #9ca3af; font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em">Rental</p>
          </div>
        </Link>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex" style="align-items: center; gap: 0.25rem">
          <Link href="/#armada" class="nav-link">Armada</Link>
          <Link href="/#simulasi" class="nav-link">Simulasi Harga</Link>
          <Link href="/#cara-sewa" class="nav-link">Cara Sewa</Link>
        </nav>

        <!-- CTA Buttons -->
        <div class="hidden md:flex" style="align-items: center; gap: 0.75rem">
          <Link v-if="canLogin" href="/login" class="nb-btn nb-btn-outline nb-btn-sm" style="color: white; border-color: white">
            Masuk
          </Link>
          <Link v-if="canRegister" href="/register" class="nb-btn nb-btn-primary nb-btn-sm">
            Daftar Gratis
          </Link>
        </div>

        <!-- Mobile Menu Toggle -->
        <button
          @click="mobileMenuOpen = !mobileMenuOpen"
          class="md:hidden"
          style="background: none; border: none; cursor: pointer; color: white; padding: 0.5rem"
          aria-label="Toggle menu"
        >
          <svg v-if="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Mobile Menu -->
      <div
        v-if="mobileMenuOpen"
        style="
          background: var(--color-black);
          border-top: 2px solid rgba(255,255,255,0.1);
          padding: 1rem 1.5rem;
        "
        class="md:hidden animate-slide-in"
      >
        <div style="display: flex; flex-direction: column; gap: 0.5rem">
          <Link href="/#armada" class="nav-link" @click="mobileMenuOpen = false">Armada</Link>
          <Link href="/#simulasi" class="nav-link" @click="mobileMenuOpen = false">Simulasi Harga</Link>
          <Link href="/#cara-sewa" class="nav-link" @click="mobileMenuOpen = false">Cara Sewa</Link>
          <div style="display: flex; gap: 0.75rem; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.1)">
            <Link v-if="canLogin" href="/login" class="nb-btn nb-btn-outline nb-btn-sm" style="color: white; border-color: white; flex: 1; justify-content: center">Masuk</Link>
            <Link v-if="canRegister" href="/register" class="nb-btn nb-btn-primary nb-btn-sm" style="flex: 1; justify-content: center">Daftar</Link>
          </div>
        </div>
      </div>
    </header>

    <!-- Page Content -->
    <main style="flex: 1">
      <slot />
    </main>

    <!-- Footer -->
    <footer style="background: var(--color-black); color: white; border-top: 3px solid var(--color-yellow)">
      <div style="max-width: 1200px; margin: 0 auto; padding: 3rem 1.5rem">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 2rem">

          <!-- Brand -->
          <div>
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem">
              <div style="width: 2rem; height: 2rem; background: var(--color-yellow); border: 2px solid white; display: flex; align-items: center; justify-content: center; font-weight: 900; color: black; font-size: 0.7rem">MJ</div>
              <p style="font-weight: 900; font-size: 1rem">Maju Jaya Rental</p>
            </div>
            <p style="color: #9ca3af; font-size: 0.875rem; line-height: 1.7">
              Solusi sewa mobil terpercaya dengan armada terawat dan proses booking yang mudah.
            </p>
          </div>

          <!-- Quick Links -->
          <div>
            <p style="font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem; color: var(--color-yellow); margin-bottom: 1rem">Menu</p>
            <div style="display: flex; flex-direction: column; gap: 0.5rem">
              <Link href="/#armada" style="color: #9ca3af; font-size: 0.875rem; transition: color 0.15s" @mouseenter="e => e.target.style.color='white'" @mouseleave="e => e.target.style.color='#9ca3af'">Armada Kendaraan</Link>
              <Link href="/#simulasi" style="color: #9ca3af; font-size: 0.875rem; transition: color 0.15s" @mouseenter="e => e.target.style.color='white'" @mouseleave="e => e.target.style.color='#9ca3af'">Simulasi Harga</Link>
              <Link href="/#cara-sewa" style="color: #9ca3af; font-size: 0.875rem; transition: color 0.15s" @mouseenter="e => e.target.style.color='white'" @mouseleave="e => e.target.style.color='#9ca3af'">Cara Sewa</Link>
            </div>
          </div>

          <!-- Contact -->
          <div>
            <p style="font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem; color: var(--color-yellow); margin-bottom: 1rem">Kontak</p>
            <div style="display: flex; flex-direction: column; gap: 0.75rem">
              <div style="display: flex; align-items: flex-start; gap: 0.5rem">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; color: var(--color-yellow); flex-shrink: 0; margin-top: 2px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span style="color: #9ca3af; font-size: 0.875rem">+62 812 3456 7890</span>
              </div>
              <div style="display: flex; align-items: flex-start; gap: 0.5rem">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; color: var(--color-yellow); flex-shrink: 0; margin-top: 2px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span style="color: #9ca3af; font-size: 0.875rem">Jl. Raya Bandung No. 1,<br>Bandung, Jawa Barat</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem">
          <p style="color: #6b7280; font-size: 0.75rem">
            &copy; {{ new Date().getFullYear() }} Maju Jaya Rental. Hak cipta dilindungi.
          </p>
          <div style="display: flex; align-items: center; gap: 0.5rem">
            <div style="width: 8px; height: 8px; background: var(--color-green); border-radius: 50%"></div>
            <p style="color: #6b7280; font-size: 0.75rem">Sistem berjalan normal</p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  canLogin:    { type: Boolean, default: true },
  canRegister: { type: Boolean, default: true },
});

const mobileMenuOpen = ref(false);
</script>

<style scoped>
.nav-link {
  display: block;
  color: #d1d5db;
  font-weight: 600;
  font-size: 0.875rem;
  padding: 0.5rem 0.75rem;
  border-radius: 4px;
  text-decoration: none;
  transition: all 0.15s ease;
  letter-spacing: 0.02em;
}
.nav-link:hover {
  color: var(--color-yellow);
  background: rgba(250, 204, 21, 0.08);
}
</style>
