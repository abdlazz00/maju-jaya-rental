<template>
  <div class="min-h-screen flex items-center justify-center bg-[#F0F0F0] py-12 px-4 sm:px-6 lg:px-8">
    <div v-motion-fade class="max-w-md w-full nb-card bg-white p-8">
      <div class="text-center mb-8">
        <h2 class="text-3xl font-extrabold text-black">Maju Jaya Rental</h2>
        <p class="mt-2 text-sm text-gray-700">Pendaftaran Akun Customer Baru</p>
      </div>

      <form class="space-y-4" @submit.prevent="submit">
        <div>
          <label for="name" class="block text-sm font-bold text-black mb-1">Nama Lengkap</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            required
            class="w-full nb-input p-2"
            placeholder="Nama sesuai KTP"
          />
          <span v-if="form.errors.name" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.name }}</span>
        </div>

        <div>
          <label for="email" class="block text-sm font-bold text-black mb-1">Email</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="w-full nb-input p-2"
            placeholder="nama@email.com"
          />
          <span v-if="form.errors.email" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.email }}</span>
        </div>

        <div>
          <label for="nik" class="block text-sm font-bold text-black mb-1">NIK (Nomor Induk Kependudukan)</label>
          <input
            id="nik"
            v-model="form.nik"
            type="text"
            required
            class="w-full nb-input p-2"
            placeholder="16 digit NIK"
          />
          <span v-if="form.errors.nik" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.nik }}</span>
        </div>

        <div>
          <label for="phone" class="block text-sm font-bold text-black mb-1">No. WhatsApp</label>
          <input
            id="phone"
            v-model="form.phone"
            type="text"
            required
            class="w-full nb-input p-2"
            placeholder="Contoh: 08123456789"
          />
          <span v-if="form.errors.phone" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.phone }}</span>
        </div>

        <div>
          <label for="address" class="block text-sm font-bold text-black mb-1">Alamat Lengkap</label>
          <textarea
            id="address"
            v-model="form.address"
            required
            rows="2"
            class="w-full nb-input p-2"
            placeholder="Alamat tempat tinggal saat ini"
          ></textarea>
          <span v-if="form.errors.address" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.address }}</span>
        </div>

        <div>
          <label for="password" class="block text-sm font-bold text-black mb-1">Password</label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            required
            class="w-full nb-input p-2"
            placeholder="Minimal 8 karakter"
          />
          <span v-if="form.errors.password" class="text-red-600 text-xs font-bold mt-1 block">{{ form.errors.password }}</span>
        </div>

        <div>
          <label for="password_confirmation" class="block text-sm font-bold text-black mb-1">Konfirmasi Password</label>
          <input
            id="password_confirmation"
            v-model="form.password_confirmation"
            type="password"
            required
            class="w-full nb-input p-2"
            placeholder="Ketik ulang password"
          />
        </div>

        <div class="pt-2">
          <button
            type="submit"
            :disabled="form.processing"
            class="w-full nb-btn bg-[#FF6B6B] text-black font-bold p-3 uppercase tracking-wider hover:bg-[#FF5252] transition-colors"
          >
            {{ form.processing ? 'Mendaftarkan...' : 'Daftar' }}
          </button>
        </div>
      </form>

      <div class="mt-4 text-center">
        <p class="text-sm text-gray-700">
          Sudah punya akun?
          <a href="/login" class="font-bold text-black underline">Masuk di sini</a>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  email: '',
  nik: '',
  phone: '',
  address: '',
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.post('/register', {
    onFinish: () => form.reset('password', 'password_confirmation'),
  });
};
</script>
