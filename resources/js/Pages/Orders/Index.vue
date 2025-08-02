<template>
  <Head title="Orders" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Orders</h2>
    </template>
    <div class="p-6 dark:bg-gray-900">
      <h1 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Orders</h1>
      <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
        <div class="flex flex-wrap gap-2 items-center">
          <input v-model="search" @keyup.enter="applyFilters" type="text" placeholder="Search by client name..." class="border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <input v-model="startDate" type="date" class="border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <span class="dark:text-gray-300">-</span>
          <input v-model="endDate" type="date" class="border rounded px-3 py-2 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <select v-model="statuses" multiple class="border rounded px-3 py-2 min-w-[120px] dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
            <option value="queued">Queued</option>
            <option value="in_progress">In Progress</option>
            <option value="complete">Complete</option>
          </select>
          <select v-model="selectedServices" multiple class="border rounded px-3 py-2 min-w-[120px] dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
            <option v-for="service in services" :key="service.id" :value="service.id">{{ service.name }}</option>
          </select>
          <select v-model="selectedEmployees" multiple class="border rounded px-3 py-2 min-w-[120px] dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
            <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
          </select>
          <input v-model="minPrice" type="number" step="0.01" placeholder="Min Price" class="border rounded px-3 py-2 w-24 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <input v-model="maxPrice" type="number" step="0.01" placeholder="Max Price" class="border rounded px-3 py-2 w-24 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
          <button @click="applyFilters" class="bg-blue-600 text-white px-3 py-2 rounded dark:bg-blue-700">Filter</button>
          <button @click="resetFilters" class="bg-gray-200 text-gray-700 px-3 py-2 rounded hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">Reset Filters</button>
        </div>
        <div class="flex space-x-2 items-center">
          <span v-if="selected.length > 0" class="text-sm text-blue-700 font-semibold dark:text-blue-300">{{ selected.length }} selected</span>
          <button v-if="selected.length > 0" @click="selected = []" class="text-xs px-2 py-1 rounded bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">Clear Selection</button>
          <button @click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800">Export to Excel</button>
          <button @click="exportPDF" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800 dark:bg-gray-800 dark:hover:bg-gray-900">Export to PDF</button>
          <button @click="bulkDelete" :disabled="selected.length === 0" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 disabled:opacity-50 dark:bg-red-700 dark:hover:bg-red-800">Bulk Delete</button>
          <Link href="/orders/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800">Add Order</Link>
          <button @click="showUpdateStatus = true" :disabled="selected.length === 0" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50 dark:bg-indigo-700 dark:hover:bg-indigo-800">Update Status</button>
          <button @click="showAssignEmployee = true" :disabled="selected.length === 0" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 disabled:opacity-50 dark:bg-purple-700 dark:hover:bg-purple-800">Assign Employee</button>
        </div>
      </div>
      <table v-if="filteredOrders.length > 0" class="min-w-full bg-white border text-xs md:text-sm dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
        <thead class="dark:bg-gray-900">
          <tr>
            <th class="px-4 py-2 border dark:border-gray-700"><input type="checkbox" :checked="allSelected" @change="toggleAll" /></th>
            <th class="px-4 py-2 border cursor-pointer select-none dark:border-gray-700" @click="sortBy('id')">
              Order #
              <span v-if="sort === 'id'">{{ direction === 'asc' ? '\u25b2' : '\u25bc' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none dark:border-gray-700" @click="sortBy('client')">
              Client
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none dark:border-gray-700" @click="sortBy('service')">
              Services
              <span v-if="sort === 'service'">{{ direction === 'asc' ? '\u25b2' : '\u25bc' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none dark:border-gray-700" @click="sortBy('status')">
              Statuses
              <span v-if="sort === 'status'">{{ direction === 'asc' ? '\u25b2' : '\u25bc' }}</span>
            </th>
            <th class="px-4 py-2 border cursor-pointer select-none dark:border-gray-700" @click="sortBy('employee')">
              Employees
              <span v-if="sort === 'employee'">{{ direction === 'asc' ? '\u25b2' : '\u25bc' }}</span>
            </th>
            <th class="px-4 py-2 border dark:border-gray-700">Quantities</th>
            <th class="px-4 py-2 border dark:border-gray-700">Payment Status</th>
            <th class="px-4 py-2 border dark:border-gray-700">Created At</th>
            <th class="px-4 py-2 border dark:border-gray-700">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in filteredOrders" :key="order.id" class="dark:hover:bg-gray-700">
            <td class="px-4 py-2 border dark:border-gray-700"><input type="checkbox" :value="order.id" v-model="selected" /></td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ order.id }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ order.client?.name || '' }}</td>
            <td class="px-4 py-2 border dark:border-gray-700">
              <span v-if="order.services && order.services.length">
                <span v-for="(srv, idx) in order.services" :key="srv.id">
                  {{ srv.name }}<span v-if="idx < order.services.length - 1">, </span>
                </span>
              </span>
              <span v-else>-</span>
            </td>
            <td class="px-4 py-2 border dark:border-gray-700">
              <span v-if="order.services && order.services.length">
                <span v-for="(srv, idx) in order.services" :key="srv.id">
                  {{ srv.pivot.status }}<span v-if="idx < order.services.length - 1">, </span>
                </span>
              </span>
              <span v-else>-</span>
            </td>
            <td class="px-4 py-2 border dark:border-gray-700">
              <span v-if="order.services && order.services.length">
                <span v-for="(srv, idx) in order.services" :key="srv.id">
                  <span v-if="srv.pivot.employee_id">
                    {{ employees.find(e => e.id === srv.pivot.employee_id)?.name || 'N/A' }}
                  </span>
                  <span v-else>N/A</span>
                  <span v-if="idx < order.services.length - 1">, </span>
                </span>
              </span>
              <span v-else>-</span>
            </td>
            <td class="px-4 py-2 border dark:border-gray-700">
              <span v-if="order.services && order.services.length">
                <span v-for="(srv, idx) in order.services" :key="srv.id">
                  {{ srv.pivot.quantity || 1 }}<span v-if="idx < order.services.length - 1">, </span>
                </span>
              </span>
              <span v-else>-</span>
            </td>
            <td class="px-4 py-2 border dark:border-gray-700">
              <span :class="getPaymentStatusClass(order.payment_status)" class="px-2 py-1 rounded text-xs font-semibold">
                {{ getPaymentStatusText(order.payment_status) }}
              </span>
            </td>
            <td class="px-4 py-2 border dark:border-gray-700">{{ formatDate(order.created_at) }}</td>
            <td class="px-4 py-2 border space-x-2 dark:border-gray-700">
              <Link :href="`/orders/${order.id}`" class="text-blue-600 hover:underline dark:text-blue-400">View</Link>
              <Link :href="`/orders/${order.id}/edit`" class="text-yellow-600 hover:underline dark:text-yellow-400">Edit</Link>
              <button @click="deleteOrder(order.id)" class="text-red-600 hover:underline dark:text-red-400">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-else class="flex flex-col items-center justify-center py-12 text-gray-500 dark:text-gray-400">
        <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" /></svg>
        <span class="text-lg">No orders found. Try adjusting your filters.</span>
      </div>
      <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div class="text-sm text-gray-600 dark:text-gray-300">
          Showing {{ orders.from }}-{{ orders.to }} of {{ orders.total }} orders
        </div>
        <div class="flex items-center gap-2">
          <label for="pageSize" class="text-sm dark:text-gray-300">Rows per page:</label>
          <select id="pageSize" v-model.number="pageSize" @change="changePageSize" class="border rounded px-2 py-1 text-sm dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>
        <Pagination :links="orders.links" />
      </div>
    </div>
  </AuthenticatedLayout>
  <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow flex items-center space-x-2">
      <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
      <span>Loading...</span>
    </div>
  </div>
  <div v-if="showUpdateStatus" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="update-status-title">
    <div class="bg-white p-6 rounded shadow max-w-md w-full">
      <h2 id="update-status-title" class="text-lg font-bold mb-2">Update Status for Selected Orders</h2>
      <select v-model="updateStatus" class="border rounded px-3 py-2 w-full mb-4" aria-label="New status">
        <option value="">Select status</option>
        <option value="queued">Queued</option>
        <option value="in_progress">In Progress</option>
        <option value="complete">Complete</option>
      </select>
      <div class="flex justify-end space-x-2">
        <button @click="showUpdateStatus = false" class="px-4 py-2 rounded bg-gray-300" aria-label="Cancel update status">Cancel</button>
        <button @click="submitUpdateStatus" :disabled="!updateStatus" class="px-4 py-2 rounded bg-indigo-600 text-white" aria-label="Update status">Update</button>
      </div>
    </div>
  </div>
  <div v-if="showAssignEmployee" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" role="dialog" aria-modal="true" aria-labelledby="assign-employee-title">
    <div class="bg-white p-6 rounded shadow max-w-md w-full">
      <h2 id="assign-employee-title" class="text-lg font-bold mb-2">Assign Employee to Selected Orders</h2>
      <select v-model="assignEmployee" class="border rounded px-3 py-2 w-full mb-4" aria-label="Assign employee">
        <option value="">Select employee</option>
        <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
      </select>
      <div class="flex justify-end space-x-2">
        <button @click="showAssignEmployee = false" class="px-4 py-2 rounded bg-gray-300" aria-label="Cancel assign employee">Cancel</button>
        <button @click="submitAssignEmployee" :disabled="!assignEmployee" class="px-4 py-2 rounded bg-purple-600 text-white" aria-label="Assign employee">Assign</button>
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
import { formatTZS, formatDate } from '@/utils';
import { Head } from '@inertiajs/vue3';

const loading = ref(false);
Inertia.on('start', () => { loading.value = true; });
Inertia.on('finish', () => { loading.value = false; });

const props = defineProps({
  orders: Object,
  filters: Object,
  employees: Array,
  services: Array
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || ''); // legacy, for compatibility
const statuses = ref(props.filters?.statuses || []);
const startDate = ref(props.filters?.startDate || '');
const endDate = ref(props.filters?.endDate || '');
const selected = ref([]);
const selectedServices = ref(props.filters?.services || []);
const selectedEmployees = ref(props.filters?.employees || []);
const minPrice = ref(props.filters?.minPrice || '');
const maxPrice = ref(props.filters?.maxPrice || '');
const sort = ref(props.filters?.sort || '');
const direction = ref(props.filters?.direction || 'asc');
const pageSize = ref(Number(props.orders?.per_page || 10));

const allSelected = computed(() => {
  return props.orders.data.length > 0 && props.orders.data.every(o => selected.value.includes(o.id));
});

function toggleAll(e) {
  if (e.target.checked) {
    selected.value = props.orders.data.map(o => o.id);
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
  Inertia.get('/orders', {
    ...getCurrentFilters(),
    perPage: pageSize.value,
  }, { preserveState: true, replace: true });
}

function resetFilters() {
  search.value = '';
  statuses.value = [];
  startDate.value = '';
  endDate.value = '';
  selectedServices.value = [];
  selectedEmployees.value = [];
  minPrice.value = '';
  maxPrice.value = '';
  applyFilters();
}

function deleteOrder(id) {
  if (confirm('Are you sure you want to delete this order?')) {
    Inertia.delete(`/orders/${id}`);
  }
}

function bulkDelete() {
  if (selected.value.length === 0) return;
  if (confirm(`Are you sure you want to delete ${selected.value.length} orders?`)) {
    Inertia.post('/orders/bulk-delete', { ids: selected.value }, {
      onSuccess: () => { selected.value = []; }
    });
  }
}

function exportExcel() {
  const params = new URLSearchParams({
    search: search.value,
    statuses: statuses.value,
    startDate: startDate.value,
    endDate: endDate.value
  });
  window.open(`/orders/export/excel?${params.toString()}`, '_blank');
}

function exportPDF() {
  const params = new URLSearchParams({
    search: search.value,
    statuses: statuses.value,
    startDate: startDate.value,
    endDate: endDate.value
  });
  window.open(`/orders/export/pdf?${params.toString()}`, '_blank');
}

function changePageSize() {
  Inertia.get('/orders', {
    ...getCurrentFilters(),
    perPage: pageSize.value,
    page: 1,
  }, { preserveState: true, replace: true });
}

function getCurrentFilters() {
  return {
    search: search.value,
    statuses: statuses.value,
    startDate: startDate.value,
    endDate: endDate.value,
    services: selectedServices.value,
    employees: selectedEmployees.value,
    minPrice: minPrice.value,
    maxPrice: maxPrice.value,
    sort: sort.value,
    direction: direction.value,
  };
}

const showUpdateStatus = ref(false);
const showAssignEmployee = ref(false);
const updateStatus = ref('');
const assignEmployee = ref('');

function submitUpdateStatus() {
  Inertia.post('/orders/bulk-update-status', { ids: selected.value, status: updateStatus.value }, {
    onSuccess: () => {
      showUpdateStatus.value = false;
      updateStatus.value = '';
      selected.value = [];
    }
  });
}
function submitAssignEmployee() {
  Inertia.post('/orders/bulk-assign-employee', { ids: selected.value, employee_id: assignEmployee.value }, {
    onSuccess: () => {
      showAssignEmployee.value = false;
      assignEmployee.value = '';
      selected.value = [];
    }
  });
}

// Dynamic frontend filtering
const filteredOrders = computed(() => {
  let data = props.orders.data;
  // Search by client name
  if (search.value) {
    data = data.filter(order => (order.client?.name || '').toLowerCase().includes(search.value.toLowerCase()));
  }
  // Date range
  if (startDate.value) {
    data = data.filter(order => order.created_at >= startDate.value);
  }
  if (endDate.value) {
    data = data.filter(order => order.created_at <= endDate.value);
  }
  // Statuses
  if (statuses.value.length > 0) {
    data = data.filter(order => order.services && order.services.some(srv => statuses.value.includes(srv.pivot.status)));
  }
  // Services
  if (selectedServices.value.length > 0) {
    data = data.filter(order => order.services && order.services.some(srv => selectedServices.value.includes(srv.id)));
  }
  // Employees
  if (selectedEmployees.value.length > 0) {
    data = data.filter(order => order.services && order.services.some(srv => selectedEmployees.value.includes(srv.pivot.employee_id)));
  }
  // Price range
  if (minPrice.value) {
    data = data.filter(order => order.services && order.services.some(srv => Number(srv.pivot.price) >= Number(minPrice.value)));
  }
  if (maxPrice.value) {
    data = data.filter(order => order.services && order.services.some(srv => Number(srv.pivot.price) <= Number(maxPrice.value)));
  }
  return data;
});

// Payment status helper functions
function getPaymentStatusText(status) {
  switch (status) {
    case 'paid':
      return 'Paid';
    case 'partially_paid':
      return 'Partial';
    case 'unpaid':
      return 'Unpaid';
    default:
      return 'Unknown';
  }
}

function getPaymentStatusClass(status) {
  switch (status) {
    case 'paid':
      return 'bg-green-100 text-green-800';
    case 'partially_paid':
      return 'bg-yellow-100 text-yellow-800';
    case 'unpaid':
      return 'bg-red-100 text-red-800';
    default:
      return 'bg-gray-100 text-gray-800';
  }
}
</script>
