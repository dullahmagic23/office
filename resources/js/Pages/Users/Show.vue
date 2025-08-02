<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">User Details</h1>
    </template>
    <div class="bg-white dark:bg-gray-900 shadow rounded p-6 max-w-lg border border-gray-100 dark:border-gray-800">
      <div class="mb-2 text-gray-800 dark:text-gray-100"><strong>Name:</strong> {{ user.name }}</div>
      <div class="mb-2 text-gray-800 dark:text-gray-100"><strong>Email:</strong> {{ user.email }}</div>
      <div class="mb-2 text-gray-800 dark:text-gray-100"><strong>Roles:</strong> {{ user.roles.map(r => r.name).join(', ') }}</div>
      <div class="mt-4 flex gap-2">
        <Link :href="route('users.edit', user.id)">
          <PrimaryButton>Edit</PrimaryButton>
        </Link>
        <Link :href="route('users.index')">
          <SecondaryButton>Back</SecondaryButton>
        </Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  user: Object,
});
</script>
