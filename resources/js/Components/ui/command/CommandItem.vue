<script setup>
const emit = defineEmits(['select']);
function onClick() {
  emit('select');
}
</script>
<template>
  <div @click="onClick" tabindex="0" class="cursor-pointer px-4 py-2 hover:bg-gray-100 focus:bg-gray-100 text-gray-800 text-sm flex items-center">
    <slot />
  </div>
</template>
