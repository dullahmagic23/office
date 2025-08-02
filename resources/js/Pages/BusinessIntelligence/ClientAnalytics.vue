<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Client Analytics
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h1 class="text-2xl font-bold mb-4">Client Analytics</h1>

            <div class="flex items-center mb-6 sticky top-0 z-10 bg-white/90 dark:bg-gray-900/90 backdrop-blur border-b border-gray-200 dark:border-gray-700 pb-2">
              <label class="mr-2 font-semibold">Period:</label>
              <select v-model="selectedPeriod" @change="changePeriod" class="border rounded px-2 py-1">
                <option value="month">This Month</option>
                <option value="quarter">This Quarter</option>
                <option value="year">This Year</option>
              </select>
            </div>

            <div v-if="loading" class="text-center py-10 text-gray-500">Loading...</div>
            <div v-else-if="!segments && !topClients && !atRiskClients && !behaviorPatterns" class="text-center py-10 text-gray-500">No client data available.</div>
            <div v-else>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <BICard accent="blue">
                  <h2 class="font-semibold mb-2">Client Segments</h2>
                  <ul>
                    <li v-for="(clients, segment) in (segments || {})" :key="segment" class="mb-1">
                      <span class="capitalize font-medium">{{ segment }}:</span>
                      <span class="text-gray-700 dark:text-gray-300">{{ clients && clients.length ? clients.length : 0 }}</span>
                    </li>
                  </ul>
                </BICard>
                <BICard accent="green">
                  <h2 class="font-semibold mb-2">Top Clients</h2>
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                      <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800">
                          <th class="text-left p-2 font-medium">Name</th>
                          <th class="text-right p-2 font-medium">Revenue</th>
                          <th class="text-right p-2 font-medium">Orders</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="client in (topClients || [])" :key="client.id" class="even:bg-gray-50 even:dark:bg-gray-800">
                          <td class="p-2">{{ client.name || 'Unknown' }}</td>
                          <td class="p-2 text-right">{{ typeof client.total_revenue === 'number' ? formatTZS(client.total_revenue) : '-' }}</td>
                          <td class="p-2 text-right">{{ typeof client.order_count === 'number' ? client.order_count : '-' }}</td>
                        </tr>
                        <tr v-if="(topClients || []).length === 0">
                          <td colspan="3" class="text-center text-gray-400 dark:text-gray-500 py-4">No top clients found.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </BICard>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <BICard accent="red">
                  <h2 class="font-semibold mb-2">At-Risk Clients</h2>
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                      <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800">
                          <th class="text-left p-2 font-medium">Name</th>
                          <th class="text-right p-2 font-medium">Days Since Last Order</th>
                          <th class="text-right p-2 font-medium">Revenue</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="client in (atRiskClients || [])" :key="client.id" class="even:bg-gray-50 even:dark:bg-gray-800">
                          <td class="p-2">{{ client.name || 'Unknown' }}</td>
                          <td class="p-2 text-right">{{ typeof client.days_since_last_order === 'number' ? client.days_since_last_order : '-' }}</td>
                          <td class="p-2 text-right">{{ typeof client.total_revenue === 'number' ? formatTZS(client.total_revenue) : '-' }}</td>
                        </tr>
                        <tr v-if="(atRiskClients || []).length === 0">
                          <td colspan="3" class="text-center text-gray-400 dark:text-gray-500 py-4">No at-risk clients found.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </BICard>
                <BICard accent="purple">
                  <h2 class="font-semibold mb-2">Behavior Patterns</h2>
                  <div v-if="behaviorPatterns">
                    <div class="mb-2"><span class="font-medium">Order Frequency:</span> <span class="text-gray-700 dark:text-gray-300">{{ behaviorPatterns.order_frequency?.length || 0 }}</span></div>
                    <div class="mb-2"><span class="font-medium">Payment Behavior:</span> <span class="text-gray-700 dark:text-gray-300">{{ behaviorPatterns.payment_behavior?.length || 0 }}</span></div>
                    <div class="mb-2"><span class="font-medium">Service Preferences:</span> <span class="text-gray-700 dark:text-gray-300">{{ behaviorPatterns.service_preferences?.length || 0 }}</span></div>
                    <div class="mb-2"><span class="font-medium">Seasonal Patterns:</span> <span class="text-gray-700 dark:text-gray-300">{{ behaviorPatterns.seasonal_patterns?.length || 0 }}</span></div>
                  </div>
                  <div v-else class="text-gray-400 dark:text-gray-500 py-4">No behavior patterns found.</div>
                </BICard>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';
import BICard from '@/Components/BICard.vue';

const props = defineProps({
  segments: Object,
  topClients: Array,
  atRiskClients: Array,
  behaviorPatterns: Object,
  period: String,
});

const loading = ref(false);
const selectedPeriod = ref(props.period || 'month');

// Coerce all total_revenue values to numbers
const topClients = computed(() =>
  (props.topClients || []).map(client => ({
    ...client,
    total_revenue: Number(client.total_revenue)
  }))
);

const atRiskClients = computed(() =>
  (props.atRiskClients || []).map(client => ({
    ...client,
    total_revenue: Number(client.total_revenue)
  }))
);

const segments = computed(() => {
  const segs = {};
  for (const key in props.segments || {}) {
    segs[key] = (props.segments[key] || []).map(client => ({
      ...client,
      total_revenue: Number(client.total_revenue)
    }));
  }
  return segs;
});

const behaviorPatterns = computed(() => {
  if (!props.behaviorPatterns) return {};
  const bp = { ...props.behaviorPatterns };
  if (bp.order_frequency) {
    bp.order_frequency = bp.order_frequency.map(pattern => ({
      ...pattern,
      order_count: Number(pattern.order_count),
      avg_days_between_orders: Number(pattern.avg_days_between_orders)
    }));
  }
  if (bp.payment_behavior) {
    bp.payment_behavior = bp.payment_behavior.map(pattern => ({
      ...pattern,
      avg_payment_delay: Number(pattern.avg_payment_delay),
      orders_with_payments: Number(pattern.orders_with_payments)
    }));
  }
  // Add similar coercion for other patterns if needed
  return bp;
});

watch(selectedPeriod, (val) => {
  changePeriod();
});

function changePeriod() {
  loading.value = true;
  router.get(route('bi.clients'), { period: selectedPeriod.value }, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => loading.value = false,
  });
}
</script>


