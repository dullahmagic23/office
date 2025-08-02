<template>
  <div v-if="show" :class="[type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700', 'border px-4 py-3 rounded relative mb-4 flex items-center justify-between']">
    <span>{{ message }}</span>
    <button @click="show = false" class="ml-4 text-xl leading-none">&times;</button>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import { defineProps } from 'vue';

const props = defineProps({
  message: String,
  type: {
    type: String,
    default: 'success',
  }
});

const show = ref(!!props.message);
let timeout = null;

watch(() => props.message, (val) => {
  show.value = !!val;
  if (show.value) {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
      show.value = false;
    }, 4000);
  }
});

onMounted(() => {
  if (show.value) {
    timeout = setTimeout(() => {
      show.value = false;
    }, 4000);
  }
});
</script>
