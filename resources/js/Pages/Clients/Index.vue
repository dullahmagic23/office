<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';

// Props from Inertia
const props = defineProps({
  clients: Object,
  filters: Object
});

const search = ref(props.filters?.search || '');
const sort = ref(props.filters?.sort || 'name');
const direction = ref(props.filters?.direction || 'asc');
const pageSize = ref(10);
const selected = ref([]);
const showUpdateTags = ref(false);
const showAdjustCredit = ref(false);
const updateTags = ref('');
const loading = ref(false);

// For select all checkbox
const allSelected = computed(() => {
  return props.clients?.data?.length > 0 && selected.value.length === props.clients.data.length;
});
function toggleAll() {
  if (allSelected.value) {
    selected.value = [];
  } else {
    selected.value = props.clients.data.map(c => c.id);
  }
}

function applyFilters() {
  loading.value = true;
  router.get('/clients', {
    search: search.value,
    sort: sort.value,
    direction: direction.value,
    per_page: pageSize.value
  }, {
    preserveState: true,
    replace: true,
    onFinish: () => loading.value = false
  });
}
function resetFilters() {
  search.value = '';
  sort.value = 'name';
  direction.value = 'asc';
  applyFilters();
}
function exportExcel() {
  window.open(`/clients/export/excel?search=${encodeURIComponent(search.value)}&sort=${sort.value}&direction=${direction.value}`);
}
function exportPDF() {
  window.open(`/clients/export/pdf?search=${encodeURIComponent(search.value)}&sort=${sort.value}&direction=${direction.value}`);
}
function bulkDelete() {
  if (!selected.value.length) return;
  if (confirm('Are you sure you want to delete the selected clients?')) {
    loading.value = true;
    router.post('/clients/bulk-delete', { ids: selected.value }, {
      onSuccess: () => selected.value = [],
      onFinish: () => loading.value = false
    });
  }
}
function deleteClient(id) {
  if (confirm('Are you sure you want to delete this client?')) {
    loading.value = true;
    router.delete(`/clients/${id}`, {
      onFinish: () => loading.value = false
    });
  }
}
function changePageSize() {
  applyFilters();
}
function submitUpdateTags() {
  if (!updateTags.value || !selected.value.length) return;
  loading.value = true;
  router.post('/clients/update-tags', {
    ids: selected.value,
    tags: updateTags.value
  }, {
    onSuccess: () => {
      showUpdateTags.value = false;
      updateTags.value = '';
    },
    onFinish: () => loading.value = false
  });
}
</script>
<template>
  <Head title="Clients" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Clients</h2>
    </template>
    <div class="p-6 bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
      <h1 class="text-2xl font-bold mb-4">Clients</h1>
      <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
        <div class="flex flex-wrap gap-2 items-center">
          <input v-model="search" @keyup.enter="applyFilters" type="text" placeholder="Search by name or phone..." class="border rounded px-3 py-2 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" />
          <select v-model="sort" class="border rounded px-3 py-2 min-w-[120px] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
            <option value="name">Name</option>
            <option value="email">Email</option>
            <option value="created_at">Created At</option>
          </select>
          <select v-model="direction" class="border rounded px-3 py-2 min-w-[120px] dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
          </select>
          <button @click="applyFilters" class="bg-blue-600 text-white px-3 py-2 rounded">Filter</button>
          <button @click="resetFilters" class="bg-gray-200 text-gray-700 px-3 py-2 rounded hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">Reset Filters</button>
        </div>
        <div class="flex space-x-2 items-center">
          <span v-if="selected.length > 0" class="text-sm text-blue-700 dark:text-blue-300 font-semibold">{{ selected.length }} selected</span>
          <button v-if="selected.length > 0" @click="selected = []" class="text-xs px-2 py-1 rounded bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">Clear Selection</button>
          <button @click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export to Excel</button>
          <button @click="exportPDF" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Export to PDF</button>
          <button @click="bulkDelete" :disabled="selected.length === 0" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 disabled:opacity-50">Bulk Delete</button>
          <Link href="/clients/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Client</Link>
          <button @click="showUpdateTags = true" :disabled="selected.length === 0" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50">Update Tags</button>
          <button @click="showAdjustCredit = true" :disabled="selected.length === 0" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 disabled:opacity-50">Adjust Credit</button>
        </div>
      </div>
      <table v-if="clients.data.length > 0" class="min-w-full bg-white dark:bg-gray-900 border text-xs md:text-sm dark:border-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="px-4 py-2 border dark:border-gray-700"><input type="checkbox" :checked="allSelected" @change="toggleAll" /></th>
            <th class="px-4 py-2 border dark:border-gray-700">ID</th>
            <th class="px-4 py-2 border dark:border-gray-700">User ID</th>
            <th class="px-4 py-2 border dark:border-gray-700">Name</th>
            <th class="px-4 py-2 border dark:border-gray-700">Phone</th>
            <th class="px-4 py-2 border dark:border-gray-700">Created At</th>
            <th class="px-4 py-2 border dark:border-gray-700">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="client in clients.data" :key="client.id" class="dark:hover:bg-gray-800">
            <td class="px-4 py-2 border dark:border-gray-700"><input type="checkbox" :value="client.id" v-model="selected" /></td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ client.id }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ client.user_id }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ client.name }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ client.phone }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ client.created_at ? new Date(client.created_at).toLocaleString() : '' }}</td>
            <td class="px-4 py-2 border dark:border-gray-700 space-x-2">
              <Link :href="`/clients/${client.id}`" class="text-blue-600 dark:text-blue-400 hover:underline">View</Link>
              <Link :href="`/clients/${client.id}/edit`" class="text-yellow-600 dark:text-yellow-400 hover:underline">Edit</Link>
              <button @click="deleteClient(client.id)" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-else class="flex flex-col items-center justify-center py-12 text-gray-500 dark:text-gray-400">
        <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" /></svg>
        <span class="text-lg">No clients found. Try adjusting your filters.</span>
      </div>
      <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div class="text-sm text-gray-600 dark:text-gray-300">
          Showing {{ clients.from }}-{{ clients.to }} of {{ clients.total }} clients
        </div>
        <div class="flex items-center gap-2">
          <label for="pageSize" class="text-sm">Rows per page:</label>
          <select id="pageSize" v-model.number="pageSize" @change="changePageSize" class="border rounded px-2 py-1 text-sm dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>
        <Pagination :links="clients.links" />
      </div>
    </div>
    <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
      <div class="bg-white dark:bg-gray-900 p-6 rounded shadow flex items-center space-x-2">
        <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
        <span>Loading...</span>
      </div>
    </div>
    <div v-if="showUpdateTags" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="update-tags-title">
      <div class="bg-white dark:bg-gray-900 p-6 rounded shadow max-w-md w-full">
        <h2 id="update-tags-title" class="text-lg font-bold mb-2">Update Tags for Selected Clients</h2>
        <input v-model="updateTags" type="text" class="border rounded px-3 py-2 w-full mb-4 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" placeholder="Enter new tags (comma separated)" aria-label="New tags" />
        <div class="flex justify-end space-x-2">
          <button @click="showUpdateTags = false" class="px-4 py-2 rounded bg-gray-300 dark:bg-gray-700 dark:text-gray-200" aria-label="Cancel update tags">Cancel</button>
          <button @click="submitUpdateTags" :disabled="!updateTags" class="px-4 py-2 rounded bg-indigo-600 text-white" aria-label="Update tags">Update</button>
        </div>
      </div>
    </div>
    <div v-if="showAdjustCredit" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="adjust-credit-title">
      <div class="bg-white dark:bg-gray-900 p-6 rounded shadow max-w-md w-full">
        <h2 id="adjust-credit-title" class="text-lg font-bold mb-2">Adjust Credit for Selected Clients</h2>
        <!-- Add your adjust credit form here -->
        <div class="flex justify-end space-x-2 mt-4">
          <button @click="showAdjustCredit = false" class="px-4 py-2 rounded bg-gray-300 dark:bg-gray-700 dark:text-gray-200">Cancel</button>
          <button disabled class="px-4 py-2 rounded bg-purple-600 text-white opacity-50 cursor-not-allowed">Adjust (Not implemented)</button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
