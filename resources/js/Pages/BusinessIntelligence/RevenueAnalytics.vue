<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Revenue Analytics
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h1 class="text-2xl font-bold mb-4">Revenue Analytics</h1>

            <div class="flex items-center justify-between mb-6">
              <div class="flex items-center">
                <label class="mr-2 font-semibold">Period:</label>
                <select v-model="selectedPeriod" @change="changePeriod" class="border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
                  <option value="month">This Month</option>
                  <option value="quarter">This Quarter</option>
                  <option value="year">This Year</option>
                </select>
              </div>
              <button @click="exportData" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                Export Data
              </button>
            </div>

  <div v-if="loading" class="text-center py-10 text-gray-500 dark:text-gray-400">Loading...</div>
  <div v-else-if="!revenueData" class="text-center py-10 text-gray-500 dark:text-gray-400">No revenue data available.</div>
    <div v-else>
      <!-- Revenue Overview Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <BICard title="Total Revenue" :value="revenueData && typeof revenueData.total_revenue === 'number' ? formatTZS(revenueData.total_revenue) : '-'">
          <template #description>
            <p class="text-sm text-gray-500">Total revenue for the selected period.</p>
          </template>
        </BICard>
        <BICard title="Growth Rate" :value="revenueData && typeof revenueData.growth_rate === 'number' && revenueData.growth_rate >= 0 ? (revenueData.growth_rate * 100).toFixed(1) + '%' : '-'">
          <template #description>
            <p class="text-sm text-gray-500">Percentage change from the previous period.</p>
          </template>
        </BICard>
        <BICard title="Average Order Value" :value="revenueData && typeof revenueData.avg_order_value === 'number' ? formatTZS(revenueData.avg_order_value) : '-'">
          <template #description>
            <p class="text-sm text-gray-500">Average value of orders for the selected period.</p>
          </template>
        </BICard>
        <BICard title="Revenue per Client" :value="revenueData && typeof revenueData.revenue_per_client === 'number' ? formatTZS(revenueData.revenue_per_client) : '-'">
          <template #description>
            <p class="text-sm text-gray-500">Average revenue per client for the selected period.</p>
          </template>
        </BICard>
      </div>

      <!-- Revenue Trends -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <BICard title="Revenue Trends" :loading="loading">
          <div class="space-y-2">
            <div v-for="trend in (revenueData.trends || [])" :key="trend.period" class="flex justify-between items-center">
              <span class="font-medium">{{ trend.period }}</span>
              <span class="text-right">
                {{ typeof trend.revenue === 'number' ? formatTZS(trend.revenue) : '-' }}
                <span class="text-xs ml-2" :class="trend.change >= 0 ? 'text-green-600' : 'text-red-600'">
                  ({{ trend.change >= 0 ? '+' : '' }}{{ typeof trend.change === 'number' ? (trend.change * 100).toFixed(1) + '%' : '-' }})
                </span>
              </span>
            </div>
          </div>
        </BICard>

        <BICard title="Revenue by Service" :loading="loading">
          <div class="space-y-2">
            <div v-for="service in (revenueData.revenue_by_service || [])" :key="service.service_name" class="flex justify-between items-center">
              <span class="font-medium">{{ service.service_name }}</span>
              <span class="text-right">
                {{ typeof service.revenue === 'number' ? formatTZS(service.revenue) : '-' }}
                <span class="text-xs text-gray-500">({{ typeof service.percentage === 'number' ? (service.percentage * 100).toFixed(1) + '%' : '-' }})</span>
              </span>
            </div>
          </div>
        </BICard>
      </div>

      <!-- Forecast Data -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <BICard title="Revenue Forecast" :loading="loading">
          <div class="space-y-3">
            <div v-for="forecast in forecastData" :key="forecast.period" class="flex justify-between items-center p-2 bg-gray-50 rounded">
              <div>
                <span class="font-medium">{{ forecast.period }}</span>
                <div class="text-sm text-gray-500">
                  Confidence: {{ percentage(forecast.confidence_level) }}
                </div>
              </div>
              <div class="text-right">
                <div class="font-bold">{{ typeof forecast.predicted_revenue === 'number' ? formatTZS(forecast.predicted_revenue) : '-' }}</div>
                <div class="text-xs text-gray-500">
                  Range: {{ typeof forecast.lower_bound === 'number' ? formatTZS(forecast.lower_bound) : '-' }} - {{ typeof forecast.upper_bound === 'number' ? formatTZS(forecast.upper_bound) : '-' }}
                </div>
              </div>
            </div>
          </div>
        </BICard>

        <BICard title="Seasonal Factors" :loading="loading">
          <div class="space-y-2">
            <div v-for="factor in seasonalFactors" :key="factor.month" class="flex justify-between items-center">
              <span class="font-medium">{{ getMonthName(factor.month) }}</span>
              <span class="text-right">
                {{ percentage(factor.factor) }}
                <span class="text-xs text-gray-500">({{ typeof factor.adjustment === 'number' ? (factor.adjustment * 100).toFixed(1) + '%' : '-' }} adjustment)</span>
              </span>
            </div>
          </div>
        </BICard>
      </div>

      <!-- Growth Analysis -->
      <BICard title="Growth Analysis" :loading="loading">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="text-center p-3 bg-blue-50 rounded">
            <div class="text-lg font-bold text-blue-600">{{ revenueData && typeof revenueData.monthly_growth === 'number' ? (revenueData.monthly_growth * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Monthly Growth</div>
          </div>
          <div class="text-center p-3 bg-green-50 rounded">
            <div class="text-lg font-bold text-green-600">{{ revenueData && typeof revenueData.quarterly_growth === 'number' ? (revenueData.quarterly_growth * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Quarterly Growth</div>
          </div>
          <div class="text-center p-3 bg-purple-50 rounded">
            <div class="text-lg font-bold text-purple-600">{{ revenueData && typeof revenueData.yearly_growth === 'number' ? (revenueData.yearly_growth * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Yearly Growth</div>
          </div>
        </div>
      </BICard>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';
import BICard from '@/Components/BICard.vue';

const props = defineProps({
  revenueData: Object,
  forecastData: Array,
  seasonalFactors: Array,
  period: String,
});

const loading = ref(false);
const selectedPeriod = ref(props.period || 'month');

watch(selectedPeriod, () => {
  changePeriod();
});

function changePeriod() {
  loading.value = true;
  router.get(route('bi.revenue'), { period: selectedPeriod.value }, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => loading.value = false,
  });
}

function exportData() {
  router.get(route('bi.revenue.export'), { period: selectedPeriod.value });
}

function getMonthName(month) {
  const months = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
  ];
  return months[month - 1] || `Month ${month}`;
}

function percentage(value) {
  if (typeof value !== 'number') return value;
  return `${(value * 100).toFixed(1)}%`;
}
</script>
