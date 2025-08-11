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
      <h1 class="text-3xl font-semibold text-gray-800 dark:text-white">🔔 Notifications</h1>
    </template>

    <div class="max-w-4xl mx-auto py-10 px-6 space-y-6">
      <div v-if="props.notifications.data.length === 0" class="text-center text-gray-400 dark:text-gray-500 py-16">
        No notifications available.
      </div>

      <ul v-else class="bg-white dark:bg-gray-900 rounded-lg shadow divide-y divide-gray-200 dark:divide-gray-700">
        <li
          v-for="n in props.notifications.data"
          :key="n.id"
          @click="markAsRead(n)"
          class="p-5 flex items-start gap-4 cursor-pointer transition-colors duration-150 hover:bg-gray-50 dark:hover:bg-gray-800"
          :class="{ 'bg-gray-50 dark:bg-gray-800': !n.read_at }"
        >
          <!-- Unread dot -->
          <span
            v-if="!n.read_at"
            class="w-3 h-3 mt-2 rounded-full bg-indigo-500 flex-shrink-0"
            title="Unread"
          ></span>

          <div class="flex-1">
            <Link :href="route('notifications.show', n.id)" class="block space-y-1">
              <p class="text-sm sm:text-base text-gray-800 dark:text-gray-100 font-medium">
                {{ n.data?.message || 'No message content.' }}
              </p>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                {{ new Date(n.created_at).toLocaleString() }}
              </p>
            </Link>
          </div>
        </li>
      </ul>

      <!-- Pagination -->
      <div
        v-if="props.notifications.meta?.last_page > 1"
        class="flex items-center justify-center gap-3 pt-4"
      >
        <Link
          v-if="props.notifications.links.prev"
          :href="props.notifications.links.prev"
          class="px-4 py-2 text-sm font-medium border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-100 dark:hover:bg-gray-700"
        >
          Previous
        </Link>

        <span class="text-sm text-gray-600 dark:text-gray-300">
          Page {{ props.notifications.meta.current_page }} of {{ props.notifications.meta.last_page }}
        </span>

        <Link
          v-if="props.notifications.links.next"
          :href="props.notifications.links.next"
          class="px-4 py-2 text-sm font-medium border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-100 dark:hover:bg-gray-700"
        >
          Next
        </Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
