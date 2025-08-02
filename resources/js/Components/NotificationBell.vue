<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const notifications = ref([]);
const unreadCount = ref(0);
const dropdownOpen = ref(false);
const loading = ref(false);
const error = ref(null);

const fetchNotifications = async () => {
  loading.value = true;
  error.value = null;
  try {
    // Use the API endpoint that returns JSON, not the Inertia page
    const res = await axios.get('/api/notifications'); // <-- change here
    const data = res.data;
    notifications.value = data.data || data; // fallback if not paginated
    unreadCount.value = notifications.value.filter(n => !n.read_at).length;
  } catch (e) {
    error.value = 'Failed to load notifications.';
    notifications.value = [];
    unreadCount.value = 0;
    console.error('NotificationBell fetch error:', e);
  } finally {
    loading.value = false;
  }
};

const markAsRead = async (notification) => {
  if (!notification.read_at) {
    try {
      await axios.post(`/notifications/${notification.id}/read`);
      notification.read_at = new Date().toISOString();
      unreadCount.value = notifications.value.filter(n => !n.read_at).length;
    } catch (e) {
      // Optionally handle error
    }
  }
};

onMounted(fetchNotifications);
</script>

<template>
  <div class="relative">
    <button @click="dropdownOpen = !dropdownOpen; if (dropdownOpen) fetchNotifications();" class="relative focus:outline-none">
      <svg class="w-6 h-6 text-gray-500 hover:text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
      </svg>
      <span v-if="unreadCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5">{{ unreadCount }}</span>
    </button>
    <div v-if="dropdownOpen" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border z-50">
      <div class="p-4 border-b font-semibold text-gray-700 flex items-center justify-between">
        Notifications
        <button @click="fetchNotifications" class="text-xs text-indigo-500 hover:underline">Refresh</button>
      </div>
      <div v-if="loading" class="p-4 text-center text-gray-400">Loading...</div>
      <div v-else-if="error" class="p-4 text-center text-red-500">{{ error }}</div>
      <div v-else-if="notifications.length === 0" class="p-4 text-center text-gray-400">No notifications</div>
      <ul v-else class="max-h-80 overflow-y-auto divide-y divide-gray-100">
        <li v-for="n in notifications" :key="n.id" @click="markAsRead(n)" class="p-4 hover:bg-gray-50 cursor-pointer flex items-start gap-2" :class="{ 'bg-gray-50': !n.read_at }">
          <div class="flex-1">
            <div class="text-sm text-gray-800" v-if="n.data && n.data.message">{{ n.data.message }}</div>
            <div class="text-xs text-gray-400 mt-1">{{ new Date(n.created_at).toLocaleString() }}</div>
          </div>
          <span v-if="!n.read_at" class="w-2 h-2 bg-indigo-500 rounded-full mt-2"></span>
        </li>
      </ul>
      <div class="p-2 text-center border-t">
        <a href="/notifications" class="text-xs text-indigo-600 hover:underline">View all</a>
      </div>
    </div>
  </div>
</template>

<style scoped>
</style>
