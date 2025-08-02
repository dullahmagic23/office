<script setup>

import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  notifications: Object,
});

const markAsRead = async (notification) => {
  if (!notification.read_at) {
    await fetch(`/notifications/${notification.id}/read`, { method: 'POST' });
    notification.read_at = new Date().toISOString();
  }
};
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Notifications</h1>
    </template>
    <div class="max-w-3xl mx-auto py-10 px-4">
      <div v-if="props.notifications.data.length === 0" class="text-gray-400 dark:text-gray-500 text-center py-12">No notifications found.</div>
      <ul v-else class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900 rounded-xl shadow">
        <li
          v-for="n in props.notifications.data"
          :key="n.id"
          class="p-5 flex items-start gap-3 hover:bg-gray-50 dark:hover:bg-gray-800 transition cursor-pointer"
          :class="{ 'bg-gray-50 dark:bg-gray-800': !n.read_at }"
          @click="markAsRead(n)"
        >
          <div class="flex-1">
            <Link :href="route('notifications.show', n.id)" class="block">
              <div class="text-base text-gray-800 dark:text-gray-100" v-if="n.data && n.data.message">{{ n.data.message }}</div>
              <div class="text-xs text-gray-400 dark:text-gray-400 mt-1">{{ new Date(n.created_at).toLocaleString() }}</div>
            </Link>
          </div>
          <span v-if="!n.read_at" class="w-2 h-2 bg-indigo-500 rounded-full mt-2"></span>
        </li>
      </ul>
      <div class="mt-6 flex justify-center" v-if="props.notifications.meta && props.notifications.meta.last_page > 1">
        <nav class="inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
          <Link v-if="props.notifications.links.prev" :href="props.notifications.links.prev" class="px-3 py-1 rounded-l-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">Prev</Link>
          <span class="px-3 py-1 border-t border-b border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200">
            Page {{ props.notifications.meta.current_page }} of {{ props.notifications.meta.last_page }}
          </span>
          <Link v-if="props.notifications.links.next" :href="props.notifications.links.next" class="px-3 py-1 rounded-r-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">Next</Link>
        </nav>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
</style>
