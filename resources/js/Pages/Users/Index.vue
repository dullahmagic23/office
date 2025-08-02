<template>
  <Head title="Users" />
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Users</h1>
    </template>
    <div class="p-6 bg-white dark:bg-gray-900 rounded-lg shadow border border-gray-100 dark:border-gray-800">
      <div class="mb-4 flex justify-between items-center">
        <form @submit.prevent="searchUsers" class="flex gap-2">
          <input v-model="filters.search" type="text" placeholder="Search by name or email..." class="border rounded px-2 py-1 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700" />
          <PrimaryButton type="submit">Search</PrimaryButton>
        </form>
        <Link :href="route('users.create')">
          <PrimaryButton>Add User</PrimaryButton>
        </Link>
      </div>
      <table class="min-w-full bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
        <thead>
          <tr>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Name</th>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Email</th>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Roles</th>
            <th class="px-4 py-2 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 dark:hover:bg-gray-800">
            <td class="border px-4 py-2 border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-100">{{ user.name }}</td>
            <td class="border px-4 py-2 border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-100">{{ user.email }}</td>
            <td class="border px-4 py-2 border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300">{{ user.roles.map(r => r.name).join(', ') }}</td>
            <td class="border px-4 py-2 flex gap-2 border-gray-200 dark:border-gray-800">
              <Link :href="route('users.show', user.id)">
                <PrimaryButton>View</PrimaryButton>
              </Link>
              <Link :href="route('users.edit', user.id)">
                <SecondaryButton>Edit</SecondaryButton>
              </Link>
              <DangerButton @click="deleteUser(user.id)">Delete</DangerButton>
            </td>
          </tr>
        </tbody>
      </table>
      <Pagination :links="users.links" class="mt-4" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router, Link, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  users: Object,
  filters: Object,
});

const filters = ref({ ...props.filters });

function searchUsers() {
  router.get(route('users.index'), filters.value, { preserveState: true, replace: true });
}

function deleteUser(id) {
  if (confirm('Are you sure you want to delete this user?')) {
    router.delete(route('users.destroy', id));
  }
}
</script>
