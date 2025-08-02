<script setup>
import { ref, watch } from 'vue';
const props = defineProps({
  modelValue: Boolean
});
const emit = defineEmits(['update:modelValue']);
const show = ref(props.modelValue);
watch(() => props.modelValue, v => show.value = v);
watch(show, v => emit('update:modelValue', v));
function close() { show.value = false; }
</script>
<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-xl p-0 overflow-hidden transition-all duration-200">
      <div class="flex justify-end p-2">
        <button @click="close" class="text-gray-400 hover:text-blue-600 rounded-full p-2 transition focus:outline-none focus:ring-2 focus:ring-blue-200">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <div class="px-4 pb-4 pt-0">
        <slot />
      </div>
    </div>
  </div>
</template>
