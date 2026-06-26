<template>
  <div>
    <label class="nb-label">Foto Kendaraan (Maks {{ maxPhotos }})</label>

    <!-- Existing photos (edit mode) -->
    <div v-if="existingPhotos.length" class="flex flex-wrap gap-3 mb-4">
      <div
        v-for="photo in existingPhotos"
        :key="photo.id"
        class="relative group"
        style="width: 7rem; height: 7rem; border: 3px solid var(--color-black)"
      >
        <img
          :src="`/storage/${photo.photo_path}`"
          style="width: 100%; height: 100%; object-fit: cover"
          alt="Foto kendaraan"
        />
        <button
          type="button"
          @click="$emit('delete-photo', photo)"
          class="absolute inset-0 flex items-center justify-center text-white"
          style="background: rgba(0,0,0,0.6); font-size: 1.5rem; opacity: 0; transition: opacity 0.2s; border: none; cursor: pointer"
          @mouseenter="e => e.target.style.opacity = 1"
          @mouseleave="e => e.target.style.opacity = 0"
        >
          🗑
        </button>
      </div>
    </div>

    <!-- Drop zone -->
    <div
      :style="{
        border: '3px dashed var(--color-black)',
        borderRadius: 'var(--radius)',
        padding: '1.5rem',
        textAlign: 'center',
        cursor: 'pointer',
        transition: 'background 0.15s',
        background: isDragging ? '#fef9c3' : 'white',
      }"
      @dragover.prevent="isDragging = true"
      @dragleave="isDragging = false"
      @drop.prevent="onDrop"
      @click="fileInput.click()"
    >
      <p class="font-bold" style="font-size: 0.875rem">📁 Klik atau drag foto ke sini</p>
      <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem">
        JPG, PNG, WEBP · Maks 3MB/foto · Sisa slot: {{ slotsLeft }}
      </p>
    </div>
    <input
      ref="fileInput"
      type="file"
      accept="image/jpeg,image/png,image/webp"
      multiple
      style="display: none"
      @change="onFileChange"
    />

    <!-- Preview new photos -->
    <div v-if="previews.length" class="flex flex-wrap gap-3 mt-4">
      <div
        v-for="(preview, idx) in previews"
        :key="idx"
        class="relative"
        style="width: 7rem; height: 7rem; border: 3px solid var(--color-black)"
      >
        <img :src="preview" style="width: 100%; height: 100%; object-fit: cover" alt="Preview" />
        <button
          type="button"
          @click="removePreview(idx)"
          style="
            position: absolute; top: 0; right: 0;
            background: var(--color-red); color: white;
            width: 1.5rem; height: 1.5rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 700;
            border: none; cursor: pointer
          "
        >✕</button>
      </div>
    </div>

    <p v-if="error" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; margin-top: 0.5rem">
      {{ error }}
    </p>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  existingPhotos: { type: Array, default: () => [] },
  maxPhotos:      { type: Number, default: 5 },
  modelValue:     { type: Array, default: () => [] },
});

const emit = defineEmits(['update:modelValue', 'delete-photo']);

const fileInput   = ref(null);
const isDragging  = ref(false);
const previews    = ref([]);
const selectedFiles = ref([]);
const error       = ref('');

const slotsLeft = computed(() =>
  props.maxPhotos - props.existingPhotos.length - selectedFiles.value.length
);

function onDrop(e) {
  isDragging.value = false;
  addFiles(Array.from(e.dataTransfer.files));
}

function onFileChange(e) {
  addFiles(Array.from(e.target.files));
  e.target.value = '';
}

function addFiles(files) {
  error.value = '';
  const imageFiles = files.filter(f =>
    ['image/jpeg', 'image/png', 'image/webp'].includes(f.type)
  );

  if (selectedFiles.value.length + props.existingPhotos.length + imageFiles.length > props.maxPhotos) {
    error.value = `Hanya bisa menambah ${slotsLeft.value} foto lagi (maks ${props.maxPhotos}).`;
    return;
  }

  imageFiles.forEach(file => {
    selectedFiles.value.push(file);
    const reader = new FileReader();
    reader.onload = e => previews.value.push(e.target.result);
    reader.readAsDataURL(file);
  });

  emit('update:modelValue', [...selectedFiles.value]);
}

function removePreview(idx) {
  previews.value.splice(idx, 1);
  selectedFiles.value.splice(idx, 1);
  emit('update:modelValue', [...selectedFiles.value]);
}
</script>
