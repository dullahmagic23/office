<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Bonuses</h2>
    </template>
    <div class="p-6">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Bonuses</h1>
        <Link href="/bonuses/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Bonus</Link>
      </div>
      <table class="min-w-full  border">
        <thead>
          <tr>
            <th class="px-4 py-2 border">Employee</th>
            <th class="px-4 py-2 border">Type</th>
            <th class="px-4 py-2 border">Amount</th>
            <th class="px-4 py-2 border">Date</th>
            <th class="px-4 py-2 border">Order</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="bonus in bonuses.data" :key="bonus.id">
            <td class="px-4 py-2 border">{{ bonus.employee?.name || '' }}</td>
            <td class="px-4 py-2 border">{{ bonus.type }}</td>
            <td class="px-4 py-2 border">{{ bonus.amount }}</td>
            <td class="px-4 py-2 border">{{ bonus.date }}</td>
            <td class="px-4 py-2 border">{{ bonus.order_id ? ('#' + bonus.order_id) : '' }}</td>
            <td class="px-4 py-2 border space-x-2">
              <Link :href="`/bonuses/${bonus.id}`" class="text-blue-600 hover:underline">View</Link>
              <Link :href="`/bonuses/${bonus.id}/edit`" class="text-yellow-600 hover:underline">Edit</Link>
              <button @click="deleteBonus(bonus.id)" class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="bonuses.links" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { defineProps } from 'vue';

const props = defineProps({
  bonuses: Object
});

function deleteBonus(id) {
  if (confirm('Are you sure you want to delete this bonus?')) {
    router.delete(`/bonuses/${id}`);
  }
}
</script>
