<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Employees</h2>
    </template>
    <div class="p-6 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 rounded shadow">
      <h1 class="text-2xl font-bold mb-4 dark:text-gray-100">Employees</h1>
      <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
        <div class="flex space-x-2">
          <input v-model="search" @keyup.enter="applyFilters" type="text" placeholder="Search by name..." class="border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <select v-model="role" @change="applyFilters" class="border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
            <option value="">All Roles</option>
            <option value="designer">Designer</option>
            <option value="printer">Printer</option>
            <option value="cashier">Cashier</option>
            <option value="admin">Admin</option>
          </select>
          <button @click="applyFilters" class="bg-blue-600 text-white px-3 py-2 rounded">Filter</button>
        </div>
        <div class="flex space-x-2">
          <button @click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export to Excel</button>
          <button @click="exportPDF" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Export to PDF</button>
          <button @click="bulkDelete" :disabled="selected.length === 0" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 disabled:opacity-50">Bulk Delete</button>
          <Link href="/employees/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Employee</Link>
        </div>
      </div>
  <table class="min-w-full bg-white dark:bg-gray-900 border dark:border-gray-700">
        <thead>
          <tr>
            <th class="px-4 py-2 border dark:border-gray-700"><input type="checkbox" :checked="allSelected" @change="toggleAll" /></th>
            <th class="px-4 py-2 border dark:border-gray-700">Name</th>
            <th class="px-4 py-2 border dark:border-gray-700">Role</th>
            <th class="px-4 py-2 border dark:border-gray-700">Department</th>
            <th class="px-4 py-2 border dark:border-gray-700">Phone</th>
            <th class="px-4 py-2 border dark:border-gray-700">Email</th>
            <th class="px-4 py-2 border dark:border-gray-700">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="employee in employees.data" :key="employee.id" class="hover:bg-gray-50 dark:hover:bg-gray-800">
            <td class="px-4 py-2 border dark:border-gray-700"><input type="checkbox" :value="employee.id" v-model="selected" /></td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ employee.name }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ employee.role }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ employee.department }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ employee.phone }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ employee.email }}</td>
            <td class="px-4 py-2 border dark:border-gray-700 space-x-2">
              <Link :href="`/employees/${employee.id}`" class="text-blue-600 dark:text-blue-400 hover:underline">View</Link>
              <Link :href="`/employees/${employee.id}/edit`" class="text-yellow-600 dark:text-yellow-400 hover:underline">Edit</Link>
              <button @click="deleteEmployee(employee.id)" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="mt-4 flex justify-center">
        <Pagination :links="employees.links" />
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  employees: Object,
  filters: Object
});

const search = ref(props.filters?.search || '');
const role = ref(props.filters?.role || '');
const selected = ref([]);

const allSelected = computed(() => {
  return props.employees.data.length > 0 && props.employees.data.every(e => selected.value.includes(e.id));
});

function toggleAll(e) {
  if (e.target.checked) {
    selected.value = props.employees.data.map(e => e.id);
  } else {
    selected.value = [];
  }
}

function applyFilters() {
  Inertia.get('/employees', { search: search.value, role: role.value }, { preserveState: true, replace: true });
}

function deleteEmployee(id) {
  if (confirm('Are you sure you want to delete this employee?')) {
    Inertia.delete(`/employees/${id}`);
  }
}

function bulkDelete() {
  if (selected.value.length === 0) return;
  if (confirm(`Are you sure you want to delete ${selected.value.length} employees?`)) {
    Inertia.post('/employees/bulk-delete', { ids: selected.value }, {
      onSuccess: () => { selected.value = []; }
    });
  }
}

function exportExcel() {
  const params = new URLSearchParams({ search: search.value, role: role.value });
  window.open(`/employees/export/excel?${params.toString()}`, '_blank');
}

function exportPDF() {
  const params = new URLSearchParams({ search: search.value, role: role.value });
  window.open(`/employees/export/pdf?${params.toString()}`, '_blank');
}
</script>
