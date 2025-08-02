<template>
  <nav v-if="links.length > 3" class="flex items-center justify-center space-x-1">
    <template v-for="(link, key) in links" :key="key">
      <span v-if="link.url === null" v-html="link.label" class="px-3 py-1 text-gray-400"></span>
      <button
        v-else
        :class="[
          'px-3 py-1 rounded',
          link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-200'
        ]"
        @click.prevent="goTo(link.url)"
        v-html="link.label"
      />
    </template>
  </nav>
</template>

<script setup>
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';

defineProps({
  links: Array
});

function goTo(url) {
  if (url) {
    Inertia.visit(url);
  }
}
</script>
