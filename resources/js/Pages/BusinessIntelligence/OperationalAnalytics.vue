<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Operational Analytics
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h1 class="text-2xl font-bold mb-4">Operational Analytics</h1>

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
                Export Operational Report
              </button>
            </div>

  <div v-if="loading" class="text-center py-10 text-gray-500 dark:text-gray-400">Loading...</div>
  <div v-else>
      <!-- Operational KPIs -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Order Completion Rate</h3>
          <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ operationalMetrics && typeof operationalMetrics.order_completion_rate === 'number' ? (operationalMetrics.order_completion_rate * 100).toFixed(1) + '%' : '-' }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Average Processing Time</h3>
          <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ operationalMetrics && typeof operationalMetrics.avg_processing_time === 'number' ? operationalMetrics.avg_processing_time : '-' }} hours</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Capacity Utilization</h3>
          <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ operationalMetrics && typeof operationalMetrics.capacity_utilization === 'number' ? (operationalMetrics.capacity_utilization * 100).toFixed(1) + '%' : '-' }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Quality Score</h3>
          <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ operationalMetrics && typeof operationalMetrics.quality_score === 'number' ? (operationalMetrics.quality_score * 100).toFixed(1) + '%' : '-' }}</p>
        </div>
      </div>

      <!-- Efficiency Analysis -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Efficiency Trends</h2>
          <div class="space-y-2">
            <div v-for="trend in (efficiencyData && efficiencyData.trends ? efficiencyData.trends : [])" :key="trend.period" class="flex justify-between items-center">
              <span class="font-medium">{{ trend.period }}</span>
              <span class="text-right">
                {{ typeof trend.efficiency === 'number' ? (trend.efficiency * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs ml-2" :class="trend.change >= 0 ? 'text-green-600' : 'text-red-600'">
                  ({{ trend.change >= 0 ? '+' : '' }}{{ typeof trend.change === 'number' ? (trend.change * 100).toFixed(1) + '%' : '-' }})
                </span>
              </span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Efficiency by Service</h2>
          <div class="space-y-2">
            <div v-for="service in (efficiencyData && efficiencyData.by_service ? efficiencyData.by_service : [])" :key="service.service_name" class="flex justify-between items-center">
              <span class="font-medium">{{ service.service_name }}</span>
              <span class="text-right">
                {{ typeof service.efficiency === 'number' ? (service.efficiency * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs text-gray-500">({{ typeof service.avg_time === 'number' ? service.avg_time : '-' }} hours avg)</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Capacity Analysis -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Capacity Utilization</h2>
          <div class="space-y-3">
            <div class="flex justify-between items-center">
              <span class="font-medium">Current Utilization</span>
              <span class="text-blue-600 font-bold">{{ capacityData && typeof capacityData.current_utilization === 'number' ? (capacityData.current_utilization * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium">Peak Utilization</span>
              <span class="text-purple-600 font-bold">{{ capacityData && typeof capacityData.peak_utilization === 'number' ? (capacityData.peak_utilization * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium">Available Capacity</span>
              <span class="text-green-600 font-bold">{{ capacityData && typeof capacityData.available_capacity === 'number' ? (capacityData.available_capacity * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium">Bottleneck Areas</span>
              <span class="text-red-600 font-bold">{{ capacityData && typeof capacityData.bottleneck_count === 'number' ? capacityData.bottleneck_count : '-' }} areas</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Capacity by Department</h2>
          <div class="space-y-2">
            <div v-for="dept in (capacityData && capacityData.by_department ? capacityData.by_department : [])" :key="dept.department" class="flex justify-between items-center">
              <span class="font-medium">{{ dept.department }}</span>
              <span class="text-right">
                {{ typeof dept.utilization === 'number' ? (dept.utilization * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs text-gray-500">({{ typeof dept.employee_count === 'number' ? dept.employee_count : '-' }} employees)</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quality Metrics -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Quality Metrics</h2>
          <div class="space-y-3">
            <div class="flex justify-between items-center">
              <span class="font-medium">Defect Rate</span>
              <span class="text-red-600 font-bold">{{ qualityMetrics && typeof qualityMetrics.defect_rate === 'number' ? (qualityMetrics.defect_rate * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium">Customer Satisfaction</span>
              <span class="text-green-600 font-bold">{{ qualityMetrics && typeof qualityMetrics.customer_satisfaction === 'number' ? (qualityMetrics.customer_satisfaction * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium">Rework Rate</span>
              <span class="text-orange-600 font-bold">{{ qualityMetrics && typeof qualityMetrics.rework_rate === 'number' ? (qualityMetrics.rework_rate * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium">First Pass Yield</span>
              <span class="text-blue-600 font-bold">{{ qualityMetrics && typeof qualityMetrics.first_pass_yield === 'number' ? (qualityMetrics.first_pass_yield * 100).toFixed(1) + '%' : '-' }}</span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Quality Trends</h2>
          <div class="space-y-2">
            <div v-for="trend in (qualityMetrics && qualityMetrics.trends ? qualityMetrics.trends : [])" :key="trend.period" class="flex justify-between items-center">
              <span class="font-medium">{{ trend.period }}</span>
              <span class="text-right">
                {{ typeof trend.quality_score === 'number' ? (trend.quality_score * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs ml-2" :class="trend.change >= 0 ? 'text-green-600' : 'text-red-600'">
                  ({{ trend.change >= 0 ? '+' : '' }}{{ typeof trend.change === 'number' ? (trend.change * 100).toFixed(1) + '%' : '-' }})
                </span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Process Analysis -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Process Bottlenecks</h2>
          <div class="space-y-2">
            <div v-for="bottleneck in (operationalMetrics && operationalMetrics.bottlenecks ? operationalMetrics.bottlenecks : [])" :key="bottleneck.process_name" class="flex justify-between items-center p-2 bg-red-50 rounded">
              <div>
                <span class="font-medium">{{ bottleneck.process_name }}</span>
                <div class="text-sm text-gray-500">{{ typeof bottleneck.delay_hours === 'number' ? bottleneck.delay_hours : '-' }} hours delay</div>
              </div>
              <div class="text-right">
                <span class="text-red-600 font-bold">{{ typeof bottleneck.impact === 'number' ? (bottleneck.impact * 100).toFixed(1) + '%' : '-' }} impact</span>
                <div class="text-xs text-gray-500">{{ typeof bottleneck.frequency === 'number' ? bottleneck.frequency : '-' }} occurrences</div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Process Improvements</h2>
          <div class="space-y-2">
            <div v-for="improvement in (operationalMetrics && operationalMetrics.improvements ? operationalMetrics.improvements : [])" :key="improvement.process_name" class="flex justify-between items-center p-2 bg-green-50 rounded">
              <div>
                <span class="font-medium">{{ improvement.process_name }}</span>
                <div class="text-sm text-gray-500">{{ improvement.improvement_type }}</div>
              </div>
              <div class="text-right">
                <span class="text-green-600 font-bold">{{ typeof improvement.efficiency_gain === 'number' ? (improvement.efficiency_gain * 100).toFixed(1) + '%' : '-' }} gain</span>
                <div class="text-xs text-gray-500">{{ typeof improvement.time_saved === 'number' ? improvement.time_saved : '-' }} hours saved</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Resource Utilization -->
      <div class="bg-white rounded shadow p-4">
        <h2 class="font-semibold mb-4">Resource Utilization</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div class="text-center p-3 bg-blue-50 rounded">
            <div class="text-lg font-bold text-blue-600">{{ operationalMetrics && typeof operationalMetrics.equipment_utilization === 'number' ? (operationalMetrics.equipment_utilization * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Equipment Utilization</div>
          </div>
          <div class="text-center p-3 bg-green-50 rounded">
            <div class="text-lg font-bold text-green-600">{{ operationalMetrics && typeof operationalMetrics.labor_utilization === 'number' ? (operationalMetrics.labor_utilization * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Labor Utilization</div>
          </div>
          <div class="text-center p-3 bg-purple-50 rounded">
            <div class="text-lg font-bold text-purple-600">{{ operationalMetrics && typeof operationalMetrics.material_utilization === 'number' ? (operationalMetrics.material_utilization * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Material Utilization</div>
          </div>
          <div class="text-center p-3 bg-orange-50 rounded">
            <div class="text-lg font-bold text-orange-600">{{ operationalMetrics && typeof operationalMetrics.space_utilization === 'number' ? (operationalMetrics.space_utilization * 100).toFixed(1) + '%' : '-' }}</div>
            <div class="text-sm text-gray-600">Space Utilization</div>
          </div>
        </div>
      </div>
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

const props = defineProps({
  operationalMetrics: Object,
  efficiencyData: Object,
  capacityData: Object,
  qualityMetrics: Object,
  period: String,
});

const loading = ref(false);
const selectedPeriod = ref(props.period || 'month');

watch(selectedPeriod, () => {
  changePeriod();
});

function changePeriod() {
  loading.value = true;
  router.get(route('bi.operational'), { period: selectedPeriod.value }, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => loading.value = false,
  });
}

function exportData() {
  router.get(route('bi.operational.export'), { period: selectedPeriod.value });
}
</script>

<script>
export default {
  filters: {
    percentage(value) {
      if (typeof value !== 'number') return value;
      return `${(value * 100).toFixed(1)}%`;
    },
  },
};
</script>
