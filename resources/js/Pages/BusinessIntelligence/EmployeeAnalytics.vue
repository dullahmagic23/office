<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Employee Analytics
      </h2>
    </template>

    <div class="py-12">
        <!-- <pre>{{ JSON.stringify(performanceMetrics, null, 2) }}</pre> -->
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h1 class="text-2xl font-bold mb-4">Employee Analytics</h1>

            <div class="flex items-center justify-between mb-6">
              <div class="flex items-center space-x-4">
                <div>
                  <label class="mr-2 font-semibold">Period:</label>
                  <select v-model="selectedPeriod" @change="changePeriod" class="border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
                    <option value="month">This Month</option>
                    <option value="quarter">This Quarter</option>
                    <option value="year">This Year</option>
                  </select>
                </div>
                <div>
                  <label class="mr-2 font-semibold">Employee:</label>
                  <select v-model="selectedEmployee" @change="changeEmployee" class="border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
                    <option value="">All Employees</option>
                    <option v-for="employee in employees" :key="employee.id" :value="employee.id">
                      {{ employee.name }}
                    </option>
                  </select>
                </div>
              </div>
              <button @click="exportData" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                Export Report
              </button>
            </div>

  <div v-if="loading" class="text-center py-10 text-gray-500 dark:text-gray-400">Loading...</div>
  <div v-else>
      <!-- Performance Overview Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <BICard accent="blue">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Average Productivity</h3>
          <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ performanceMetrics && typeof performanceMetrics.average_productivity === 'number' ? performanceMetrics.average_productivity + '%' : '-' }}</p>
        </BICard>
        <BICard accent="green">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Orders Completed</h3>
          <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ performanceMetrics && typeof performanceMetrics.total_orders_completed === 'number' ? performanceMetrics.total_orders_completed : '-' }}</p>
        </BICard>
        <BICard accent="purple">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg Productivity (Decimal)</h3>
          <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ performanceMetrics && typeof performanceMetrics.avg_productivity === 'number' ? (performanceMetrics.avg_productivity * 100).toFixed(1) + '%' : '-' }}</p>
        </BICard>
        <BICard accent="orange">
          <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Attendance Rate</h3>
          <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ performanceMetrics && typeof performanceMetrics.attendance_rate === 'number' ? (performanceMetrics.attendance_rate * 100).toFixed(1) + '%' : '-' }}</p>
        </BICard>
      </div>

      <!-- Performance Metrics -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Top Performers</h2>
          <div class="space-y-3">
            <div v-for="performer in (performanceMetrics && performanceMetrics.top_performers ? performanceMetrics.top_performers : [])" :key="performer.employee_id" class="flex justify-between items-center p-2 bg-gray-50 rounded">
              <div>
                <span class="font-medium">{{ performer.employee_name }}</span>
                <div class="text-sm text-gray-500">{{ typeof performer.orders_completed === 'number' ? performer.orders_completed : '-' }} orders</div>
              </div>
              <div class="text-right">
                <div class="font-bold text-green-600">{{ typeof performer.performance_score === 'number' ? (performer.performance_score * 100).toFixed(1) + '%' : '-' }}</div>
                <div class="text-xs text-gray-500">{{ typeof performer.revenue_generated === 'number' ? formatTZS(performer.revenue_generated) : '-' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Performance Distribution</h2>
          <div class="space-y-2">
            <div v-for="(count, range) in (performanceMetrics && performanceMetrics.performance_distribution ? performanceMetrics.performance_distribution : {})" :key="range" class="flex justify-between items-center">
              <span class="font-medium">{{ range }}</span>
              <span class="text-right">
                {{ typeof count === 'number' ? count : '-' }} employees
                <span class="text-xs text-gray-500">({{ performanceMetrics && performanceMetrics.total_employees && typeof count === 'number' ? ((count / performanceMetrics.total_employees) * 100).toFixed(1) + '%' : '-' }})</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Productivity Analysis -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Productivity Trends</h2>
          <div class="space-y-2">
            <div v-for="trend in (productivityData && productivityData.trends ? productivityData.trends : [])" :key="trend.period" class="flex justify-between items-center">
              <span class="font-medium">{{ trend.period }}</span>
              <span class="text-right">
                {{ typeof trend.productivity === 'number' ? (trend.productivity * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs ml-2" :class="trend.change >= 0 ? 'text-green-600' : 'text-red-600'">
                  ({{ trend.change >= 0 ? '+' : '' }}{{ typeof trend.change === 'number' ? (trend.change * 100).toFixed(1) + '%' : '-' }})
                </span>
              </span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Productivity by Department</h2>
          <div class="space-y-2">
            <div v-for="dept in (productivityData && productivityData.by_department ? productivityData.by_department : [])" :key="dept.department" class="flex justify-between items-center">
              <span class="font-medium">{{ dept.department }}</span>
              <span class="text-right">
                {{ typeof dept.productivity === 'number' ? (dept.productivity * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs text-gray-500">({{ typeof dept.employee_count === 'number' ? dept.employee_count : '-' }} employees)</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance Analysis -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Attendance Patterns</h2>
          <div class="space-y-2">
            <div v-for="pattern in (attendanceData && attendanceData.patterns ? attendanceData.patterns : [])" :key="pattern.day" class="flex justify-between items-center">
              <span class="font-medium">{{ pattern.day }}</span>
              <span class="text-right">
                {{ typeof pattern.attendance_rate === 'number' ? (pattern.attendance_rate * 100).toFixed(1) + '%' : '-' }}
                <span class="text-xs text-gray-500">({{ typeof pattern.avg_hours === 'number' ? pattern.avg_hours : '-' }} hours)</span>
              </span>
            </div>
          </div>
        </div>

        <div class="bg-white rounded shadow p-4">
          <h2 class="font-semibold mb-4">Overtime Analysis</h2>
          <div class="space-y-2">
            <div v-for="overtime in (attendanceData && attendanceData.overtime_analysis ? attendanceData.overtime_analysis : [])" :key="overtime.employee_id" class="flex justify-between items-center">
              <span class="font-medium">{{ overtime.employee_name }}</span>
              <span class="text-right">
                {{ typeof overtime.overtime_hours === 'number' ? overtime.overtime_hours : '-' }} hours
                <span class="text-xs text-gray-500">({{ typeof overtime.overtime_rate === 'number' ? (overtime.overtime_rate * 100).toFixed(1) + '%' : '-' }} of total)</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Skill Analysis -->
      <div class="bg-white rounded shadow p-4">
        <h2 class="font-semibold mb-4">Skill Gap Analysis</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h3 class="font-medium mb-2">Critical Skills Needed</h3>
            <div class="space-y-2">
                          <div v-for="skill in (skillGaps && skillGaps.critical_skills ? skillGaps.critical_skills : [])" :key="skill.skill_name" class="flex justify-between items-center p-2 bg-red-50 rounded">
              <span class="font-medium">{{ skill.skill_name }}</span>
              <span class="text-right">
                <span class="text-red-600 font-bold">{{ typeof skill.gap_percentage === 'number' ? (skill.gap_percentage * 100).toFixed(1) + '%' : '-' }} gap</span>
                <div class="text-xs text-gray-500">{{ typeof skill.employees_needed === 'number' ? skill.employees_needed : '-' }} employees needed</div>
              </span>
            </div>
            </div>
          </div>
          <div>
            <h3 class="font-medium mb-2">Training Recommendations</h3>
            <div class="space-y-2">
                          <div v-for="training in (skillGaps && skillGaps.training_recommendations ? skillGaps.training_recommendations : [])" :key="training.skill_name" class="flex justify-between items-center p-2 bg-blue-50 rounded">
              <span class="font-medium">{{ training.skill_name }}</span>
              <span class="text-right">
                <span class="text-blue-600 font-bold">{{ training.priority }}</span>
                <div class="text-xs text-gray-500">{{ typeof training.estimated_cost === 'number' ? formatTZS(training.estimated_cost) : '-' }}</div>
              </span>
            </div>
                          </div>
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
import BICard from '@/Components/BICard.vue';

const props = defineProps({
  performanceMetrics: Object,
  productivityData: Object,
  attendanceData: Object,
  skillGaps: Object,
  employees: Array,
  period: String,
});

const loading = ref(false);
const selectedPeriod = ref(props.period || 'month');
const selectedEmployee = ref('');

watch([selectedPeriod, selectedEmployee], () => {
  changeFilters();
});

function changePeriod() {
  changeFilters();
}

function changeEmployee() {
  changeFilters();
}

function changeFilters() {
  loading.value = true;
  const params = { period: selectedPeriod.value };
  if (selectedEmployee.value) {
    params.employee_id = selectedEmployee.value;
  }

  router.get(route('bi.employees'), params, {
    preserveState: true,
    preserveScroll: true,
    onFinish: () => loading.value = false,
  });
}

function exportData() {
  const params = { period: selectedPeriod.value };
  if (selectedEmployee.value) {
    params.employee_id = selectedEmployee.value;
  }
  router.get(route('bi.employees.export'), params);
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
