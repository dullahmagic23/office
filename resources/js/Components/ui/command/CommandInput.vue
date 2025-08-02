<script setup>
const props = defineProps({
  modelValue: String,
  placeholder: String
});
const emit = defineEmits(['update:modelValue']);
function onInput(e) {
  emit('update:modelValue', e.target.value);
}
</script>
<template>
  <div class="flex items-center border-b px-3">
    <svg class="mr-2 h-4 w-4 shrink-0 opacity-50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input
      :placeholder="placeholder || 'Search...'"
      class="flex h-10 w-full rounded-md bg-transparent py-3 text-sm outline-none placeholder:text-gray-400"
      :value="props.modelValue"
      @input="onInput"
      autofocus
    />
  </div>
</template>
