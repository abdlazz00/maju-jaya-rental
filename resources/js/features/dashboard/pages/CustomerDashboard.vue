<template>
  <div class="min-h-screen bg-[#F0F0F0] p-8">
    <div class="nb-card bg-white p-6 max-w-2xl mx-auto">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold text-black">Customer Portal</h1>
        <button @click="logout" class="nb-btn bg-red-400 py-1 px-4 font-bold text-white">Keluar</button>
      </div>
      <p class="text-gray-700">Selamat datang di portal customer Maju Jaya Rental!</p>
    </div>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
const logout = () => router.post('/logout');
</script>
