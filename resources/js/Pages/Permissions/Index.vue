<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Permissions</h1>
    </template>
    <div class="p-6">
      <div class="mb-4 flex justify-between items-center">
        <form @submit.prevent="searchPermissions" class="flex gap-2">
          <input v-model="filters.search" type="text" placeholder="Search by name..." class="border rounded px-2 py-1" />
          <PrimaryButton type="submit">Search</PrimaryButton>
        </form>
        <Link :href="route('permissions.create')">
          <PrimaryButton>Add Permission</PrimaryButton>
        </Link>
      </div>
      <table class="min-w-full bg-white border">
        <thead>
          <tr>
            <th class="px-4 py-2 border">Name</th>
            <th class="px-4 py-2 border">Guard</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="permission in permissions.data" :key="permission.id">
            <td class="border px-4 py-2">{{ permission.name }}</td>
            <td class="border px-4 py-2">{{ permission.guard_name }}</td>
            <td class="border px-4 py-2 flex gap-2">
              <Link :href="route('permissions.show', permission.id)">
                <PrimaryButton>View</PrimaryButton>
              </Link>
              <Link :href="route('permissions.edit', permission.id)">
                <SecondaryButton>Edit</SecondaryButton>
              </Link>
              <DangerButton @click="deletePermission(permission.id)">Delete</DangerButton>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="permissions.links" class="mt-4" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  permissions: Object,
  filters: Object,
});

const filters = ref({ ...props.filters });

function searchPermissions() {
  router.get(route('permissions.index'), filters.value, { preserveState: true, replace: true });
}

function deletePermission(id) {
  if (confirm('Are you sure you want to delete this permission?')) {
    router.delete(route('permissions.destroy', id));
  }
}
</script>
