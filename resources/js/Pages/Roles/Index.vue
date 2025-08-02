<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold">Roles</h1>
    </template>
    <div class="p-6">
      <div class="mb-4 flex justify-between items-center">
        <form @submit.prevent="searchRoles" class="flex gap-2">
          <input v-model="filters.search" type="text" placeholder="Search by name..." class="border rounded px-2 py-1" />
          <PrimaryButton type="submit">Search</PrimaryButton>
        </form>
        <Link :href="route('roles.create')">
          <PrimaryButton>Add Role</PrimaryButton>
        </Link>
      </div>
      <table class="min-w-full bg-white border">
        <thead>
          <tr>
            <th class="px-4 py-2 border">Name</th>
            <th class="px-4 py-2 border">Permissions</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="role in roles.data" :key="role.id">
            <td class="border px-4 py-2">{{ role.name }}</td>
            <td class="border px-4 py-2">{{ role.permissions.map(p => p.name).join(', ') }}</td>
            <td class="border px-4 py-2 flex gap-2">
              <Link :href="route('roles.show', role.id)">
                <PrimaryButton>View</PrimaryButton>
              </Link>
              <Link :href="route('roles.edit', role.id)">
                <SecondaryButton>Edit</SecondaryButton>
              </Link>
              <DangerButton @click="deleteRole(role.id)">Delete</DangerButton>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="roles.links" class="mt-4" />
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
  roles: Object,
  filters: Object,
});

const filters = ref({ ...props.filters });

function searchRoles() {
  router.get(route('roles.index'), filters.value, { preserveState: true, replace: true });
}

function deleteRole(id) {
  if (confirm('Are you sure you want to delete this role?')) {
    router.delete(route('roles.destroy', id));
  }
}
</script>
