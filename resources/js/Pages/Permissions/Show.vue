<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Permission Details</h1>
    </template>
    <div class="bg-white shadow rounded p-6 max-w-lg">
      <div class="mb-2"><strong>Name:</strong> {{ permission.name }}</div>
      <div class="mb-2"><strong>Guard Name:</strong> {{ permission.guard_name }}</div>
      <div class="mt-4 flex gap-2">
        <Link :href="route('permissions.edit', permission.id)">
          <PrimaryButton>Edit</PrimaryButton>
        </Link>
        <Link :href="route('permissions.index')">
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
  permission: Object,
});
</script>
