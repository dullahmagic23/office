<script setup>
const props = defineProps({
  heading: String
});
</script>
<template>
  <div class="py-2">
    <div v-if="props.heading" class="px-4 py-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">
      {{ props.heading }}
    </div>
    <div>
      <slot />
    </div>
  </div>
</template>
