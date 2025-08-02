<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Add Payment</h1>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Order</label>
          <select v-model="form.order_id" class="w-full border rounded px-3 py-2" required>
            <option value="" disabled>Select order</option>
            <option v-for="order in orders" :key="order.id" :value="order.id">
              #{{ order.id }} - {{ (order.client && order.client.name) ? order.client.name : 'Unknown Client' }}
              ({{ formatTZS(order.total_amount || 0) }} total, {{ formatTZS(order.remaining_amount || 0) }} remaining)
            </option>
          </select>
          <InputError :message="form.errors.order_id" />
        </div>

        <!-- Order Details -->
        <div v-if="selectedOrder" class="mb-4 p-4 bg-gray-50 rounded">
          <h3 class="font-semibold mb-2">Order Details</h3>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
              <span class="font-medium">Client:</span>
              <span class="block">{{ (selectedOrder.client && selectedOrder.client.name) ? selectedOrder.client.name : 'N/A' }}</span>
            </div>
            <div>
              <span class="font-medium">Payment Status:</span>
              <span :class="getPaymentStatusClass(selectedOrder.payment_status)" class="px-2 py-1 rounded text-xs font-semibold">
                {{ getPaymentStatusText(selectedOrder.payment_status) }}
              </span>
            </div>
            <div>
              <span class="font-medium">Total Amount:</span>
              <span class="block">{{ formatTZS(selectedOrder.total_amount || 0) }}</span>
            </div>
            <div>
              <span class="font-medium">Total Paid:</span>
              <span class="block text-green-600">{{ formatTZS(selectedOrder.total_paid || 0) }}</span>
            </div>
            <div class="col-span-2">
              <span class="font-medium">Remaining Amount:</span>
              <span class="block text-lg font-semibold" :class="getRemainingAmountClass(selectedOrder.remaining_amount || 0)">
                {{ formatTZS(selectedOrder.remaining_amount || 0) }}
              </span>
            </div>
          </div>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Amount</label>
          <input
            type="number"
            v-model="form.amount"
            class="w-full border rounded px-3 py-2"
            required
            min="0.01"
            step="0.01"
            :max="selectedOrder ? selectedOrder.remaining_amount : null"
            :disabled="selectedOrder && selectedOrder.payment_status === 'paid'"
          />
          <div v-if="selectedOrder" class="text-sm text-gray-600 mt-1">
            Maximum amount: {{ formatTZS(selectedOrder.remaining_amount || 0) }}
          </div>
          <InputError :message="form.errors.amount" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Payment Date</label>
          <input type="date" v-model="form.payment_date" class="w-full border rounded px-3 py-2" required />
          <InputError :message="form.errors.payment_date" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Payment Method</label>
          <select v-model="form.payment_method_id" class="w-full border rounded px-3 py-2" required>
            <option value="" disabled>Select payment method</option>
            <option v-for="method in paymentMethods" :key="method.id" :value="method.id">{{ method.name }}</option>
          </select>
          <InputError :message="form.errors.payment_method_id" />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Notes</label>
          <textarea v-model="form.notes" class="w-full border rounded px-3 py-2"></textarea>
          <InputError :message="form.errors.notes" />
        </div>
        <div class="flex justify-end">
          <button
            type="submit"
            :class="[
              'px-4 py-2 rounded',
              selectedOrder && selectedOrder.payment_status === 'paid'
                ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                : 'bg-blue-600 text-white hover:bg-blue-700'
            ]"
            :disabled="selectedOrder && selectedOrder.payment_status === 'paid'"
          >
            {{ selectedOrder && selectedOrder.payment_status === 'paid' ? 'Order Fully Paid' : 'Save' }}
          </button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { defineProps, onMounted, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { formatTZS } from '@/utils';

const props = defineProps({
  orders: Array,
  paymentMethods: Array
});

const form = useForm({
  order_id: '',
  amount: '',
  payment_date: '',
  payment_method_id: '',
  notes: ''
});

const selectedOrder = computed(() => {
  if (!form.order_id) return null;
  return props.orders.find(order => order.id == form.order_id);
});

onMounted(() => {
  const params = new URLSearchParams(window.location.search);
  const orderId = params.get('order_id');
  if (orderId) {
    form.order_id = orderId;
  }
});

function submit() {
  form.post('/payments');
}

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
