<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Services</h2>
    </template>
    <div class="p-6 bg-white dark:bg-gray-900 rounded-lg shadow-sm">
      <h1 class="text-2xl font-bold mb-4">Services</h1>
      <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
        <div class="flex flex-wrap gap-2 items-center w-full md:w-auto">
          <input v-model="search" @keyup.enter="applyFilters" type="text" placeholder="Search by name..." class="border rounded px-3 py-2" />
          <select v-model="selectedCategories" multiple class="border rounded px-3 py-2 min-w-[120px]">
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
          <select v-model="selectedMaterials" multiple class="border rounded px-3 py-2 min-w-[120px]">
            <option v-for="mat in materials" :key="mat.id" :value="mat.id">{{ mat.name }}</option>
          </select>
          <select v-model="selectedEmployees" multiple class="border rounded px-3 py-2 min-w-[120px]">
            <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
          </select>
          <input v-model="startDate" type="date" class="border rounded px-3 py-2" />
          <span>-</span>
          <input v-model="endDate" type="date" class="border rounded px-3 py-2" />
          <input v-model="minPrice" type="number" step="0.01" placeholder="Min Price" class="border rounded px-3 py-2 w-24" />
          <input v-model="maxPrice" type="number" step="0.01" placeholder="Max Price" class="border rounded px-3 py-2 w-24" />
          <button @click="applyFilters" class="bg-blue-600 text-white px-3 py-2 rounded">Filter</button>
          <button @click="resetFilters" class="bg-gray-200 text-gray-700 px-3 py-2 rounded hover:bg-gray-300">Reset Filters</button>
        </div>
        <div class="flex space-x-2 items-center">
          <span v-if="selected.length > 0" class="text-sm text-blue-700 font-semibold">{{ selected.length }} selected</span>
          <button v-if="selected.length > 0" @click="selected = []" class="text-xs px-2 py-1 rounded bg-gray-200 hover:bg-gray-300">Clear Selection</button>
          <button @click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export to Excel</button>
          <button @click="exportPDF" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Export to PDF</button>
          <button @click="bulkDelete" :disabled="selected.length === 0" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 disabled:opacity-50">Bulk Delete</button>
          <button @click="showAssignMaterials = true" :disabled="selected.length === 0" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50">Assign Materials</button>
          <button @click="showAssignEmployees = true" :disabled="selected.length === 0" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 disabled:opacity-50">Assign Employees</button>
          <Link href="/services/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Service</Link>
        </div>
      </div>
  <table v-if="services.data.length > 0" class="min-w-full bg-white dark:bg-gray-900 border text-xs md:text-sm">
  <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="px-4 py-2 border"><input type="checkbox" :checked="allSelected" @change="toggleAll" /></th>
            <th class="px-4 py-2 border cursor-pointer select-none" @click="sortBy('name')">
              Name
              <span v-if="sort === 'name'">{{ direction === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none" @click="sortBy('name')">
              DESCRIPTION
              <span v-if="sort === 'name'">{{ direction === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none" @click="sortBy('category')">
              Category <span v-if="selectedCategories.length" class="text-xs text-blue-600">({{ selectedCategories.length }} selected)</span>
              <span v-if="sort === 'category'">{{ direction === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none" @click="sortBy('base_price')">
              Base Price <span v-if="minPrice || maxPrice" class="text-xs text-blue-600">(filtered)</span>
              <span v-if="sort === 'base_price'">{{ direction === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="service in services.data" :key="service.id" class="hover:bg-gray-50 dark:hover:bg-gray-800">
            <td class="px-4 py-2 border"><input type="checkbox" :value="service.id" v-model="selected" /></td>
            <td class="px-4 py-2 border text-gray-900 dark:text-gray-100">{{ service.name }}</td>
            <td class="px-4 py-2 border text-gray-700 dark:text-gray-300">{{ service.description }}</td>
            <td class="px-4 py-2 border text-gray-700 dark:text-gray-300">{{ service.category?.name || '' }}</td>
            <td class="px-4 py-2 border text-gray-700 dark:text-gray-300">{{ service.base_price }}</td>
            <td class="px-4 py-2 border space-x-2">
              <Link :href="`/services/${service.id}`" class="text-blue-600 dark:text-blue-400 hover:underline">View</Link>
              <Link :href="`/services/${service.id}/edit`" class="text-yellow-600 dark:text-yellow-400 hover:underline">Edit</Link>
              <button @click="deleteService(service.id)" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
  <div v-else class="flex flex-col items-center justify-center py-12 text-gray-500 dark:text-gray-400">
        <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" /></svg>
        <span class="text-lg">No services found. Try adjusting your filters.</span>
      </div>
      <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
  <div class="text-sm text-gray-600 dark:text-gray-300">
          Showing {{ services.from }}-{{ services.to }} of {{ services.total }} services
        </div>
        <div class="flex items-center gap-2">
          <label for="pageSize" class="text-sm">Rows per page:</label>
          <select id="pageSize" v-model.number="pageSize" @change="changePageSize" class="border rounded px-2 py-1 text-sm">
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>
        <Pagination :links="services.links" />
      </div>
    </div>
    <div v-if="showAssignMaterials" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="assign-materials-title">
      <div class="bg-white p-6 rounded shadow max-w-md w-full">
        <h2 id="assign-materials-title" class="text-lg font-bold mb-2">Assign Materials to Selected Services</h2>
        <select v-model="assignMaterials" multiple class="border rounded px-3 py-2 w-full mb-4" aria-label="Select materials">
          <option v-for="mat in materials" :key="mat.id" :value="mat.id">{{ mat.name }}</option>
        </select>
        <div class="flex justify-end space-x-2">
          <button @click="showAssignMaterials = false" class="px-4 py-2 rounded bg-gray-300" aria-label="Cancel assign materials">Cancel</button>
          <button @click="submitAssignMaterials" :disabled="assignMaterials.length === 0" class="px-4 py-2 rounded bg-indigo-600 text-white" aria-label="Assign materials">Assign</button>
        </div>
      </div>
    </div>
    <div v-if="showAssignEmployees" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="assign-employees-title">
      <div class="bg-white p-6 rounded shadow max-w-md w-full">
        <h2 id="assign-employees-title" class="text-lg font-bold mb-2">Assign Employees to Selected Services</h2>
        <select v-model="assignEmployees" multiple class="border rounded px-3 py-2 w-full mb-4" aria-label="Select employees">
          <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
        </select>
        <div class="flex justify-end space-x-2">
          <button @click="showAssignEmployees = false" class="px-4 py-2 rounded bg-gray-300" aria-label="Cancel assign employees">Cancel</button>
          <button @click="submitAssignEmployees" :disabled="assignEmployees.length === 0" class="px-4 py-2 rounded bg-purple-600 text-white" aria-label="Assign employees">Assign</button>
        </div>
      </div>
    </div>
    <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded shadow flex items-center space-x-2">
        <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
        <span>Loading...</span>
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

const loading = ref(false);
Inertia.on('start', () => { loading.value = true; });
Inertia.on('finish', () => { loading.value = false; });

const props = defineProps({
  services: Object,
  categories: Array,
  materials: Array,
  employees: Array,
  filters: Object
});

const search = ref(props.filters?.search || '');
const selectedCategories = ref(props.filters?.categories || []);
const startDate = ref(props.filters?.startDate || '');
const endDate = ref(props.filters?.endDate || '');
const minPrice = ref(props.filters?.minPrice || '');
const maxPrice = ref(props.filters?.maxPrice || '');
const selected = ref([]);
const selectedMaterials = ref(props.filters?.materials || []);
const selectedEmployees = ref(props.filters?.employees || []);
const showAssignMaterials = ref(false);
const showAssignEmployees = ref(false);
const assignMaterials = ref([]);
const assignEmployees = ref([]);
const sort = ref(props.filters?.sort || '');
const direction = ref(props.filters?.direction || 'asc');
const pageSize = ref(Number(props.services?.per_page || 10));

const allSelected = computed(() => {
  return props.services.data.length > 0 && props.services.data.every(s => selected.value.includes(s.id));
});

function toggleAll(e) {
  if (e.target.checked) {
    selected.value = props.services.data.map(s => s.id);
  } else {
    selected.value = [];
  }
}

function sortBy(field) {
  if (sort.value === field) {
    direction.value = direction.value === 'asc' ? 'desc' : 'asc';
  } else {
    sort.value = field;
    direction.value = 'asc';
  }
  applyFilters();
}

function applyFilters() {
  Inertia.get('/services', {
    ...getCurrentFilters(),
    perPage: pageSize.value,
  }, { preserveState: true, replace: true });
}

function deleteService(id) {
  if (confirm('Are you sure you want to delete this service?')) {
    Inertia.delete(`/services/${id}`);
  }
}

function bulkDelete() {
  if (selected.value.length === 0) return;
  if (confirm(`Are you sure you want to delete ${selected.value.length} services?`)) {
    Inertia.post('/services/bulk-delete', { ids: selected.value }, {
      onSuccess: () => { selected.value = []; }
    });
  }
}

function exportExcel() {
  const params = new URLSearchParams();

  if (search.value) params.append('search', search.value);
  if (startDate.value) params.append('startDate', startDate.value);
  if (endDate.value) params.append('endDate', endDate.value);
  if (minPrice.value) params.append('minPrice', minPrice.value);
  if (maxPrice.value) params.append('maxPrice', maxPrice.value);

  // Handle arrays properly
  selectedCategories.value.forEach(cat => params.append('categories[]', cat));
  selectedMaterials.value.forEach(mat => params.append('materials[]', mat));
  selectedEmployees.value.forEach(emp => params.append('employees[]', emp));

  window.open(`/services/export/excel?${params.toString()}`, '_blank');
}
function exportPDF() {
  const params = new URLSearchParams();

  if (search.value) params.append('search', search.value);
  if (startDate.value) params.append('startDate', startDate.value);
  if (endDate.value) params.append('endDate', endDate.value);
  if (minPrice.value) params.append('minPrice', minPrice.value);
  if (maxPrice.value) params.append('maxPrice', maxPrice.value);

  // Handle arrays properly
  selectedCategories.value.forEach(cat => params.append('categories[]', cat));
  selectedMaterials.value.forEach(mat => params.append('materials[]', mat));
  selectedEmployees.value.forEach(emp => params.append('employees[]', emp));

  window.open(`/services/export/pdf?${params.toString()}`, '_blank');
}

function submitAssignMaterials() {
  Inertia.post('/services/bulk-assign-materials', { ids: selected.value, materials: assignMaterials.value }, {
    onSuccess: () => {
      showAssignMaterials.value = false;
      assignMaterials.value = [];
      selected.value = [];
    }
  });
}
function submitAssignEmployees() {
  Inertia.post('/services/bulk-assign-employees', { ids: selected.value, employees: assignEmployees.value }, {
    onSuccess: () => {
      showAssignEmployees.value = false;
      assignEmployees.value = [];
      selected.value = [];
    }
  });
}

function resetFilters() {
  search.value = '';
  selectedCategories.value = [];
  selectedMaterials.value = [];
  selectedEmployees.value = [];
  startDate.value = '';
  endDate.value = '';
  minPrice.value = '';
  maxPrice.value = '';
  applyFilters();
}

function changePageSize() {
  Inertia.get('/services', {
    ...getCurrentFilters(),
    perPage: pageSize.value,
    page: 1,
  }, { preserveState: true, replace: true });
}
function getCurrentFilters() {
  const filters = {
    search: search.value,
    startDate: startDate.value,
    endDate: endDate.value,
    minPrice: minPrice.value,
    maxPrice: maxPrice.value,
    sort: sort.value,
    direction: direction.value,
  };

  // Only add arrays if they have values
  if (selectedCategories.value.length > 0) {
    filters.categories = selectedCategories.value;
  }
  if (selectedMaterials.value.length > 0) {
    filters.materials = selectedMaterials.value;
  }
  if (selectedEmployees.value.length > 0) {
    filters.employees = selectedEmployees.value;
  }

  return filters;
}
</script>
