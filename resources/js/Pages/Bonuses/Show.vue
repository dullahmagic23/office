<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Bonus Details</h1>
      <div class="mb-4"><strong>Employee:</strong> {{ bonus.employee?.name || '' }}</div>
      <div class="mb-4"><strong>Type:</strong> {{ bonus.type }}</div>
      <div class="mb-4"><strong>Amount:</strong> {{ bonus.amount }}</div>
      <div class="mb-4"><strong>Date:</strong> {{ bonus.date }}</div>
      <div class="mb-4"><strong>Order:</strong> {{ bonus.order_id ? ('#' + bonus.order_id) : 'N/A' }}</div>
      <div class="flex space-x-2 mt-6">
        <Link href="/bonuses" class="bg-gray-200 px-4 py-2 rounded">Back</Link>
        <Link :href="`/bonuses/${bonus.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  bonus: Object
});
</script>
