<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Company Details</h1>
    </template>
    <div class="p-6 max-w-2xl mx-auto">
      <div v-if="!company && isAdmin">
        <Link :href="route('company.create')" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Add Company Details</Link>
      </div>
      <div v-if="company">
        <div class="mb-4 flex items-center">
          <img v-if="company.logo" :src="`/storage/${company.logo}`" alt="Logo" class="h-16 w-16 rounded mr-4" />
          <div>
            <div class="text-xl font-bold">{{ company.name }}</div>
            <div class="text-gray-600">{{ company.website }}</div>
          </div>
        </div>
        <div class="mb-2"><span class="font-semibold">Address:</span> {{ company.address }}</div>
        <div class="mb-2"><span class="font-semibold">Phone:</span> {{ company.phone }}</div>
        <div class="mb-2"><span class="font-semibold">Email:</span> {{ company.email }}</div>
        <div class="mb-2"><span class="font-semibold">Tax ID:</span> {{ company.tax_id }}</div>
        <div v-if="isAdmin" class="mt-4">
          <Link :href="route('company.edit')" class="bg-yellow-500 text-white px-4 py-2 rounded shadow hover:bg-yellow-600">Edit</Link>
        </div>
      </div>
      <div v-else class="text-gray-500">No company details set.</div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
  company: Object,
});

const page = usePage();
const isAdmin = page.props.auth.user && page.props.auth.user.roles && page.props.auth.user.roles.includes('Admin');
</script>
