<script setup>
import { onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  notification: Object,
});

onMounted(async () => {
  if (!props.notification.read_at) {
    await fetch(`/notifications/${props.notification.id}/read`, { method: 'POST' });
  }
});
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"/></svg>
        Notification
      </h1>
    </template>
    <div class="max-w-xl mx-auto py-10 px-4">
      <div class="bg-white dark:bg-gray-900 rounded-xl shadow p-6 border border-gray-100 dark:border-gray-800">
        <div class="mb-2 text-lg text-gray-800 dark:text-gray-100 whitespace-pre-line" v-if="props.notification.data && props.notification.data.message">
          {{ props.notification.data.message }}
        </div>
        <div v-else class="mb-2 text-lg text-gray-400 dark:text-gray-500 italic">No message content.</div>
        <div class="text-xs text-gray-400 dark:text-gray-500 mb-4">Received: {{ new Date(props.notification.created_at).toLocaleString() }}</div>
        <div v-if="props.notification.read_at" class="text-xs text-green-600 dark:text-green-400">Read: {{ new Date(props.notification.read_at).toLocaleString() }}</div>
        <div v-else class="text-xs text-yellow-600 dark:text-yellow-400">Unread</div>
      </div>
      <div class="mt-6">
        <Link href="/notifications" class="text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back to notifications</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
</style>
