<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Stationery Inventory</h2>
    </template>
    <div class="p-6">
      <h1 class="text-2xl font-bold mb-4">Stationery Inventory</h1>
      <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
        <div class="flex flex-wrap gap-2 items-center w-full md:w-auto">
          <input v-model="search" @keyup.enter="applyFilters" type="text" placeholder="Search by name..." class="border rounded px-3 py-2" />
          <input v-model="minStock" type="number" placeholder="Min Stock" class="border rounded px-3 py-2 w-24" />
          <input v-model="maxStock" type="number" placeholder="Max Stock" class="border rounded px-3 py-2 w-24" />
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
          <button @click="bulkDelete" :disabled="selected.length === 0" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 disabled:opacity-50" aria-label="Bulk Delete">Bulk Delete</button>
          <Link href="/stationeries/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" aria-label="Add Item">Add Item</Link>
          <button @click="showUpdatePrice = true" :disabled="selected.length === 0" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50">Update Price</button>
          <button @click="showUpdateStock = true" :disabled="selected.length === 0" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 disabled:opacity-50">Update Stock</button>
        </div>
      </div>
      <table v-if="filteredStationeries.length > 0" class="min-w-full border text-xs md:text-sm">
        <thead>
          <tr>
            <th class="px-4 py-2 border"><input type="checkbox" :checked="allSelected" @change="toggleAll" /></th>
            <th class="px-4 py-2 border cursor-pointer select-none" @click="sortBy('name')">
              Name
              <span v-if="sort === 'name'">{{ direction === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none" @click="sortBy('stock')">
              Stock
              <span v-if="sort === 'stock'">{{ direction === 'asc' ? '▲' : '▼' }}</span>
            </th>

            <th class="px-4 py-2 border">Unit</th>
            <th class="px-4 py-2 border">Price</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in filteredStationeries" :key="item.id">
            <td class="px-4 py-2 border"><input type="checkbox" :value="item.id" v-model="selected" /></td>
            <td class="px-4 py-2 border">{{ item.name }}</td>
            <td class="px-4 py-2 border">{{ item.stock }}</td>
            <td class="px-4 py-2 border">{{ item.unit?.name || 'N/A' }}</td>
            <td class="px-4 py-2 border">{{ formatTZS(item.price) }}</td>
            <td class="px-4 py-2 border space-x-2">
              <Link :href="`/stationeries/${item.id}`" class="text-blue-600 hover:underline">View</Link>
              <Link :href="`/stationeries/${item.id}/edit`" class="text-yellow-600 hover:underline">Edit</Link>
              <button @click="deleteItem(item.id)" class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-else class="flex flex-col items-center justify-center py-12 text-gray-500">
        <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" /></svg>
        <span class="text-lg">No stationery items found. Try adjusting your filters.</span>
      </div>
      <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div class="text-sm text-gray-600">
          Showing {{ filteredStationeries.length }}-{{ filteredStationeries.length }} of {{ filteredStationeries.length }} items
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
        <Pagination :links="stationeries.links" />
      </div>
    </div>
  </AuthenticatedLayout>
  <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow flex items-center space-x-2">
      <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
      <span>Loading...</span>
    </div>
  </div>
  <div v-if="showUpdatePrice" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="update-price-title">
    <div class="bg-white p-6 rounded shadow max-w-md w-full">
      <h2 id="update-price-title" class="text-lg font-bold mb-2">Update Price for Selected Items</h2>
      <input v-model="updatePrice" type="number" step="0.01" class="border rounded px-3 py-2 w-full mb-4" placeholder="Enter new price" aria-label="New price" />
      <div class="flex justify-end space-x-2">
        <button @click="showUpdatePrice = false" class="px-4 py-2 rounded bg-gray-300" aria-label="Cancel update price">Cancel</button>
        <button @click="submitUpdatePrice" :disabled="!updatePrice" class="px-4 py-2 rounded bg-indigo-600 text-white" aria-label="Update price">Update</button>
      </div>
    </div>
  </div>
  <div v-if="showUpdateStock" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="update-stock-title">
    <div class="bg-white p-6 rounded shadow max-w-md w-full">
      <h2 id="update-stock-title" class="text-lg font-bold mb-2">Update Stock for Selected Items</h2>
      <input v-model="updateStock" type="number" class="border rounded px-3 py-2 w-full mb-4" placeholder="Enter new stock value" aria-label="New stock" />
      <div class="flex justify-end space-x-2">
        <button @click="showUpdateStock = false" class="px-4 py-2 rounded bg-gray-300" aria-label="Cancel update stock">Cancel</button>
        <button @click="submitUpdateStock" :disabled="!updateStock" class="px-4 py-2 rounded bg-purple-600 text-white" aria-label="Update stock">Update</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { defineProps } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';
import { formatTZS } from '@/utils';

const loading = ref(false);
Inertia.on('start', () => { loading.value = true; });
Inertia.on('finish', () => { loading.value = false; });

const props = defineProps({
  stationeries: Object,
  filters: Object
});

const search = ref(props.filters?.search || '');
const selected = ref([]);
const minStock = ref(props.filters?.minStock || '');
const maxStock = ref(props.filters?.maxStock || '');
const minPrice = ref(props.filters?.minPrice || '');
const maxPrice = ref(props.filters?.maxPrice || '');
const sort = ref(props.filters?.sort || '');
const direction = ref(props.filters?.direction || 'asc');
const pageSize = ref(Number(props.stationeries?.per_page || 10));
const showUpdatePrice = ref(false);
const showUpdateStock = ref(false);
const updatePrice = ref('');
const updateStock = ref('');

const allSelected = computed(() => {
  return props.stationeries.data.length > 0 && props.stationeries.data.every(i => selected.value.includes(i.id));
});

// Dynamic frontend filtering
const filteredStationeries = computed(() => {
  let data = props.stationeries.data;
  if (search.value) {
    data = data.filter(item => (item.name || '').toLowerCase().includes(search.value.toLowerCase()));
  }
  if (minStock.value) {
    data = data.filter(item => Number(item.stock) >= Number(minStock.value));
  }
  if (maxStock.value) {
    data = data.filter(item => Number(item.stock) <= Number(maxStock.value));
  }
  if (minPrice.value) {
    data = data.filter(item => Number(item.price) >= Number(minPrice.value));
  }
  if (maxPrice.value) {
    data = data.filter(item => Number(item.price) <= Number(maxPrice.value));
  }
  return data;
});

function toggleAll(e) {
  if (e.target.checked) {
    selected.value = props.stationeries.data.map(i => i.id);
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
  Inertia.get('/stationeries', {
    ...getCurrentFilters(),
    perPage: pageSize.value,
  }, { preserveState: true, replace: true });
}

function resetFilters() {
  search.value = '';
  minStock.value = '';
  maxStock.value = '';
  minPrice.value = '';
  maxPrice.value = '';
  applyFilters();
}

function deleteItem(id) {
  if (confirm('Are you sure you want to delete this item?')) {
    Inertia.delete(`/stationeries/${id}`);
  }
}

function bulkDelete() {
  if (selected.value.length === 0) return;
  if (confirm(`Are you sure you want to delete ${selected.value.length} items?`)) {
    Inertia.post('/stationeries/bulk-delete', { ids: selected.value }, {
      onSuccess: () => { selected.value = []; }
    });
  }
}

function exportExcel() {
  const params = new URLSearchParams({ search: search.value });
  window.open(`/stationeries/export/excel?${params.toString()}`, '_blank');
}

function exportPDF() {
  const params = new URLSearchParams({ search: search.value });
  window.open(`/stationeries/export/pdf?${params.toString()}`, '_blank');
}

function changePageSize() {
  Inertia.get('/stationeries', {
    ...getCurrentFilters(),
    perPage: pageSize.value,
    page: 1,
  }, { preserveState: true, replace: true });
}

function getCurrentFilters() {
  return {
    search: search.value,
    minStock: minStock.value,
    maxStock: maxStock.value,
    minPrice: minPrice.value,
    maxPrice: maxPrice.value,
    sort: sort.value,
    direction: direction.value,
  };
}

function submitUpdatePrice() {
  Inertia.post('/stationeries/bulk-update-price', { ids: selected.value, price: updatePrice.value }, {
    onSuccess: () => {
      showUpdatePrice.value = false;
      updatePrice.value = '';
      selected.value = [];
    }
  });
}
function submitUpdateStock() {
  Inertia.post('/stationeries/bulk-update-stock', { ids: selected.value, stock: updateStock.value }, {
    onSuccess: () => {
      showUpdateStock.value = false;
      updateStock.value = '';
      selected.value = [];
    }
  });
}
</script>
