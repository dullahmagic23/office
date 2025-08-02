<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-5xl mx-auto">
      <h1 class="text-2xl font-bold mb-6">User Activity Log</h1>
      <div class="bg-white rounded-lg shadow p-4">
        <table class="min-w-full bg-white border rounded">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-4 py-2 border">User</th>
              <th class="px-4 py-2 border">Action</th>
              <th class="px-4 py-2 border">Description</th>
              <th class="px-4 py-2 border">Subject</th>
              <th class="px-4 py-2 border">IP Address</th>
              <th class="px-4 py-2 border">Time</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="activity in activities.data" :key="activity.id" class="hover:bg-gray-50">
              <td class="px-4 py-2 border">{{ activity.user?.name || 'System' }}</td>
              <td class="px-4 py-2 border font-semibold">{{ activity.action }}</td>
              <td class="px-4 py-2 border">{{ activity.description }}</td>
              <td class="px-4 py-2 border">{{ activity.subject_type ? activity.subject_type + '#' + activity.subject_id : '-' }}</td>
              <td class="px-4 py-2 border">{{ activity.ip_address || '-' }}</td>
              <td class="px-4 py-2 border">{{ formatDate(activity.created_at) }}</td>
            </tr>
          </tbody>
        </table>
        <Pagination :links="activities.links" class="mt-4" />
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { formatDate } from '@/utils';
import { defineProps } from 'vue';

const props = defineProps({
  activities: Object
});
</script>
