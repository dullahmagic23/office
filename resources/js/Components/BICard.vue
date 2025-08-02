
<template>
  <div :class="[
    'bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 transition hover:shadow-xl p-6',
    accentClass,
    accentDarkClass
  ]">
    <slot />
  </div>
</template>

<script setup>
const props = defineProps({
  accent: {
    type: String,
    default: '' // e.g. 'blue', 'green', 'red', etc.
  }
});

const accentClass = props.accent
  ? `border-l-4 border-${props.accent}-500`
  : '';

const accentDarkClass = props.accent
  ? `dark:border-l-4 dark:border-${props.accent}-400`
  : '';
</script>
