<template>
  <Head title="Orders Show" />
  <AuthenticatedLayout>
    <!-- Add dark mode classes to main containers, tables, and text -->
    <div class="p-6 max-w-7xl mx-auto dark:bg-gray-900">
      <div class="bg-white rounded-lg shadow p-6 mb-6 dark:bg-gray-800 dark:text-gray-100">
        <div class="flex items-center mb-4">
          <svg class="h-8 w-8 text-blue-600 mr-2 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 018 0v2m-4-4a4 4 0 00-4-4V7a4 4 0 018 0v2a4 4 0 00-4 4z" /></svg>
          <h1 class="text-2xl font-bold dark:text-gray-100">Order Details</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div><span class="font-semibold">Order #:</span> {{ order.id }}</div>
          <div><span class="font-semibold">Client:</span> {{ order.client?.name || '' }}</div>
          <div><span class="font-semibold">Deadline:</span> {{ formatDate(order.deadline) || 'N/A' }}</div>
          <div><span class="font-semibold">Priority:</span> {{ order.priority || 'N/A' }}</div>
          <div><span class="font-semibold">Created At:</span> {{ formatDate(order.created_at) }}</div>
          <div><span class="font-semibold">Payment Status:</span>
            <span :class="getPaymentStatusClass(order.payment_status)" class="px-2 py-1 rounded text-xs font-semibold">
              {{ getPaymentStatusText(order.payment_status) }}
            </span>
          </div>
        </div>
        <div class="mb-4">
          <span class="font-semibold">Notes:</span>
          <span class="block text-gray-700 bg-gray-50 rounded p-2 mt-1 dark:text-gray-200 dark:bg-gray-900">{{ order.notes || 'N/A' }}</span>
        </div>
        <div class="mb-4">
          <span class="font-semibold">Services:</span>
          <div class="overflow-x-auto">
            <table class="min-w-full bg-white border mt-2 rounded shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
              <thead class="bg-gray-100 dark:bg-gray-800">
                <tr>
                  <th class="px-4 py-2 border dark:border-gray-700">Service</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Employee</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Status</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Price</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Quantity</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="srv in order.services" :key="srv.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                  <td class="px-4 py-2 border dark:border-gray-700">{{ srv.name }}</td>
                  <td class="px-4 py-2 border dark:border-gray-700">
                    <span v-if="srv.pivot.employee_id">
                      {{ employees.find(e => e.id === srv.pivot.employee_id)?.name || 'N/A' }}
                    </span>
                    <span v-else>N/A</span>
                  </td>
                  <td class="px-4 py-2 border capitalize dark:border-gray-700">{{ srv.pivot.status.replace('_', ' ') }}</td>
                  <td class="px-4 py-2 border dark:border-gray-700">{{ formatTZS(srv.pivot.price) }}</td>
                  <td class="px-4 py-2 border dark:border-gray-700">{{ srv.pivot.quantity || 1 }}</td>
                  <td class="px-4 py-2 border dark:border-gray-700">{{ formatTZS((srv.pivot.price || 0) * (srv.pivot.quantity || 1)) }}</td>
                </tr>
              </tbody>
              <tfoot>
                <tr class="bg-gray-50 font-semibold dark:bg-gray-800">
                  <td colspan="5" class="px-4 py-2 border text-right dark:border-gray-700">Total</td>
                  <td class="px-4 py-2 border dark:border-gray-700">{{ formatTZS(order.services.reduce((sum, srv) => sum + (srv.pivot.price || 0) * (srv.pivot.quantity || 1), 0)) }}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
        <div class="mb-4">
          <span class="font-semibold">Materials / Stationery:</span>
          <div v-if="order.stationeries && order.stationeries.length" class="overflow-x-auto">
            <table class="min-w-full bg-white border mt-2 rounded shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
              <thead class="bg-gray-100 dark:bg-gray-800">
                <tr>
                  <th class="px-4 py-2 border dark:border-gray-700">Stationery</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Quantity</th>
                  <th class="px-4 py-2 border dark:border-gray-700">Unit</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in order.stationeries" :key="item.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                  <td class="px-4 py-2 border dark:border-gray-700">{{ item.name }}</td>
                  <td class="px-4 py-2 border dark:border-gray-700">{{ item.pivot.quantity }}</td>
                  <td class="px-4 py-2 border dark:border-gray-700">{{ item.unit?.name || 'N/A' }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="text-gray-500 mt-2 dark:text-gray-400">No materials/stationery used for this order.</div>
        </div>
        <div class="mb-4" v-if="order.files && order.files.length">
          <span class="font-semibold">Attached Files:</span>
          <ul class="list-disc ml-6 mt-1">
            <li v-for="file in order.files" :key="file.id">
              <a :href="file.url" target="_blank" class="text-blue-600 underline dark:text-blue-400">{{ file.name }}</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="bg-white rounded-lg shadow p-6 mb-6 dark:bg-gray-800 dark:text-gray-100">
        <h2 class="text-xl font-bold mb-4 flex items-center dark:text-gray-100">
          <svg class="h-6 w-6 text-green-600 mr-2 dark:text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 0V4m0 7v7" /></svg>
          Payments
        </h2>
        <div v-if="payments && payments.length">
          <table class="min-w-full bg-white border mb-4 rounded shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
            <thead class="bg-gray-100 dark:bg-gray-800">
              <tr>
                <th class="px-4 py-2 border dark:border-gray-700">Amount</th>
                <th class="px-4 py-2 border dark:border-gray-700">Date</th>
                <th class="px-4 py-2 border dark:border-gray-700">Payment Method</th>
                <th class="px-4 py-2 border dark:border-gray-700">Notes</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="payment in payments" :key="payment.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-4 py-2 border dark:border-gray-700">{{ formatTZS(payment.amount) }}</td>
                <td class="px-4 py-2 border dark:border-gray-700">{{ payment.payment_date }}</td>
                <td class="px-4 py-2 border dark:border-gray-700">{{ payment.payment_method?.name || payment.paymentMethod?.name || 'N/A' }}</td>
                <td class="px-4 py-2 border dark:border-gray-700">{{ payment.notes }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else class="text-gray-500 mb-4 dark:text-gray-400">No payments recorded for this order.</div>

        <!-- Payment Summary -->
        <div class="mt-10">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
              <DocumentManager :type="'App\\\Models\\\Order'" :id="order.id" />
              <span class="font-semibold">Total Amount:</span>
              <span class="block text-lg">{{ formatTZS(order.total_amount || 0) }}</span>
            </div>
            <div>
              <span class="font-semibold">Total Paid:</span>
              <span class="block text-lg text-green-600 dark:text-green-400">{{ formatTZS(order.total_paid || 0) }}</span>
            </div>
            <div>
              <span class="font-semibold">Remaining:</span>
              <span class="block text-lg" :class="getRemainingAmountClass(order.remaining_amount || 0)">
                {{ formatTZS(order.remaining_amount || 0) }}
              </span>
            </div>
          </div>
        </div>
        <Link
          :href="`/payments/create?order_id=${order.id}`"
          :class="[
            'px-4 py-2 rounded',
            order.payment_status === 'paid'
              ? 'bg-gray-400 text-gray-600 cursor-not-allowed dark:bg-gray-700 dark:text-gray-400'
              : 'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800'
          ]"
          :disabled="order.payment_status === 'paid'"
        >
          {{ order.payment_status === 'paid' ? 'Fully Paid' : 'Add Payment' }}
        </Link>
      </div>
      <div class="flex space-x-2 mt-4">
        <Link :href="`/orders/${order.id}/edit`" class="bg-yellow-500 text-white px-4 py-2 rounded dark:bg-yellow-600">Edit</Link>
        <Link href="/orders" class="bg-gray-500 text-white px-4 py-2 rounded dark:bg-gray-700">Back</Link>
      </div>
    </div>
    <div class="mt-10">
      <h2 class="text-lg font-bold mb-2 dark:text-gray-100">Documents</h2>
      <DocumentManager :type="'App\\\Models\\\Order'" :id="order.id" />
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { defineProps } from 'vue';
import { Link, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DocumentManager from '@/Components/DocumentManager.vue';
import { formatTZS, formatDate } from '@/utils';

const props = defineProps({
  order: Object,
  payments: Array,
  employees: Array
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

function getRemainingAmountClass(amount) {
  if (amount <= 0) {
    return 'text-green-600';
  } else if (amount > 0) {
    return 'text-red-600';
  }
  return 'text-gray-600';
}
</script>
