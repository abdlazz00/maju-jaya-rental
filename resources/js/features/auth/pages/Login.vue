<template>
  <div class="min-h-screen flex items-center justify-center bg-[#F0F0F0] py-12 px-4 sm:px-6 lg:px-8">
    <div v-motion-fade class="max-w-md w-full nb-card bg-white p-8">
      <div class="text-center mb-8">
        <h2 class="text-3xl font-extrabold text-black">Maju Jaya Rental</h2>
        <p class="mt-2 text-sm text-gray-700">Masuk ke akun Anda</p>
      </div>

      <form class="space-y-6" @submit.prevent="submit">
        <div>
          <label for="email" class="block text-sm font-bold text-black mb-1">Alamat Email</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="w-full nb-input p-3"
            placeholder="nama@email.com"
          />
          <span v-if="form.errors.email" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.email }}</span>
        </div>

        <div>
          <label for="password" class="block text-sm font-bold text-black mb-1">Password</label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            required
            class="w-full nb-input p-3"
            placeholder="••••••••"
          />
          <span v-if="form.errors.password" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.password }}</span>
        </div>

        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input
              id="remember"
              v-model="form.remember"
              type="checkbox"
              class="h-4 w-4 text-black border-2 border-black rounded focus:ring-0"
            />
            <label for="remember" class="ml-2 block text-sm font-bold text-black">Ingat Saya</label>
          </div>
        </div>

        <div>
          <button
            type="submit"
            :disabled="form.processing"
            class="w-full nb-btn bg-[#FFDE4D] text-black font-bold p-3 uppercase tracking-wider hover:bg-[#FEE715] transition-colors"
          >
            {{ form.processing ? 'Memproses...' : 'Masuk' }}
          </button>
        </div>
      </form>

      <div class="mt-6 text-center">
        <p class="text-sm text-gray-700">
          Belum punya akun?
          <a href="/register" class="font-bold text-black underline">Daftar sekarang</a>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post('/login', {
    onFinish: () => form.reset('password'),
  });
};
</script>
