<template>
    <AuthenticatedLayout>
      <template #header>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          Financial Analytics
        </h2>
      </template>

      <div class="py-12">
        <!-- <pre>{{ JSON.stringify($props, null, 2) }}</pre> -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
              <h1 class="text-2xl font-bold mb-4">Financial Analytics</h1>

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
                  Export Financial Report
                </button>
              </div>

              <div v-if="loading" class="text-center py-10 text-gray-500 dark:text-gray-400">Loading...</div>
              <div v-else>
                <!-- Financial KPIs -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                  <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <h3 class="text-sm font-medium text-gray-500">Net Profit</h3>
                    <p class="text-2xl font-bold" :class="financialMetrics?.net_profit >= 0 ? 'text-green-600' : 'text-red-600'">
                      {{ financialMetrics?.net_profit !== undefined ? formatTZS(financialMetrics.net_profit) : '-' }}
                    </p>
                  </div>
                  <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <h3 class="text-sm font-medium text-gray-500">Profit Margin</h3>
                    <p class="text-2xl font-bold text-blue-600">
                      {{ financialMetrics?.profit_margin !== undefined ? (financialMetrics.profit_margin * 100).toFixed(1) + '%' : '-' }}
                    </p>
                  </div>
                  <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <h3 class="text-sm font-medium text-gray-500">Cash Flow</h3>
                    <p class="text-2xl font-bold" :class="financialMetrics?.net_cash_flow >= 0 ? 'text-green-600' : 'text-red-600'">
                      {{ financialMetrics?.net_cash_flow !== undefined ? formatTZS(financialMetrics.net_cash_flow) : '-' }}
                    </p>
                  </div>
                  <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <h3 class="text-sm font-medium text-gray-500">ROI</h3>
                    <p class="text-2xl font-bold text-purple-600">
                      {{ financialMetrics?.roi !== undefined ? (financialMetrics.roi * 100).toFixed(1) + '%' : '-' }}
                    </p>
                  </div>
                </div>

                <!-- Cash Flow Analysis -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                  <div class="bg-white rounded shadow p-4">
                    <h2 class="font-semibold mb-4">Cash Flow Breakdown</h2>
                    <div class="space-y-3">
                      <div class="flex justify-between items-center">
                        <span class="font-medium">Operating Cash Flow</span>
                        <span class="text-green-600 font-bold">{{ formatTZS(cashFlowData?.operating_cash_flow) }}</span>
                      </div>
                      <div class="flex justify-between items-center">
                        <span class="font-medium">Investing Cash Flow</span>
                        <span class="text-blue-600 font-bold">{{ formatTZS(cashFlowData?.investing_cash_flow) }}</span>
                      </div>
                      <div class="flex justify-between items-center">
                        <span class="font-medium">Financing Cash Flow</span>
                        <span class="text-purple-600 font-bold">{{ formatTZS(cashFlowData?.financing_cash_flow) }}</span>
                      </div>
                      <hr class="my-2" />
                      <div class="flex justify-between items-center font-bold">
                        <span>Net Cash Flow</span>
                        <span :class="cashFlowData?.net_cash_flow >= 0 ? 'text-green-600' : 'text-red-600'">
                          {{ formatTZS(cashFlowData?.net_cash_flow) }}
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="bg-white rounded shadow p-4">
                    <h2 class="font-semibold mb-4">Cash Flow Trends</h2>
                    <div class="space-y-2">
                      <div v-for="trend in cashFlowData?.trends ?? []" :key="trend.period" class="flex justify-between items-center">
                        <span class="font-medium">{{ trend.period }}</span>
                        <span class="text-right">
                          {{ formatTZS(trend.cash_flow) }}
                          <span class="text-xs ml-2" :class="trend.change >= 0 ? 'text-green-600' : 'text-red-600'">
                            ({{ trend.change >= 0 ? '+' : '' }}{{ (trend.change * 100).toFixed(1) + '%' }})
                          </span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Profitability Analysis -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                  <div class="bg-white rounded shadow p-4">
                    <h2 class="font-semibold mb-4">Profitability Metrics</h2>
                    <div class="space-y-3">
                      <div class="flex justify-between items-center" v-for="(label, key) in profitabilityLabels" :key="key">
                        <span class="font-medium">{{ label.name }}</span>
                        <span :class="label.class + ' font-bold'">
                          {{ label.isPercent ? (profitabilityData?.[key] * 100).toFixed(1) + '%' : formatTZS(profitabilityData?.[key]) }}
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="bg-white rounded shadow p-4">
                    <h2 class="font-semibold mb-4">Profitability Trends</h2>
                    <div class="space-y-2">
                      <div v-for="trend in profitabilityData?.trends ?? []" :key="trend.period" class="flex justify-between items-center">
                        <span class="font-medium">{{ trend.period }}</span>
                        <span class="text-right">
                          {{ formatTZS(trend.profit) }}
                          <span class="text-xs ml-2" :class="trend.margin_change >= 0 ? 'text-green-600' : 'text-red-600'">
                            ({{ trend.margin_change >= 0 ? '+' : '' }}{{ (trend.margin_change * 100).toFixed(1) + '%' }} margin)
                          </span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Profit Margins by Service -->
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-8">
                  <h2 class="font-semibold mb-4">Profit Margins by Service</h2>
                  <table class="min-w-full text-sm">
                    <thead>
                      <tr>
                        <th class="text-left p-2">Service</th>
                        <th class="text-right p-2">Revenue</th>
                        <th class="text-right p-2">Estimated Costs</th>
                        <th class="text-right p-2">Profit</th>
                        <th class="text-right p-2">Profit Margin</th>
                        <th class="text-right p-2">Order Count</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in profitabilityData?.profit_margins ?? []" :key="item.service_name">
                        <td class="p-2">{{ item.service_name }}</td>
                        <td class="p-2 text-right">{{ formatTZS(item.total_revenue) }}</td>
                        <td class="p-2 text-right">{{ formatTZS(item.estimated_costs) }}</td>
                        <td class="p-2 text-right">{{ formatTZS(item.profit) }}</td>
                        <td class="p-2 text-right">{{ item.profit_margin }}%</td>
                        <td class="p-2 text-right">{{ item.order_count }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Break-Even Analysis -->
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-8">
                  <h2 class="font-semibold mb-4">Break-Even Analysis</h2>
                  <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                      <div class="text-xs text-gray-500">Break-Even Point</div>
                      <div class="font-bold">{{ profitabilityData?.break_even_analysis?.break_even_point ?? '-' }}</div>
                    </div>
                    <div>
                      <div class="text-xs text-gray-500">Contribution Margin</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.break_even_analysis?.contribution_margin) }}</div>
                    </div>
                    <div>
                      <div class="text-xs text-gray-500">Fixed Costs</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.break_even_analysis?.fixed_costs) }}</div>
                    </div>
                    <div>
                      <div class="text-xs text-gray-500">Variable Costs</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.break_even_analysis?.variable_costs) }}</div>
                    </div>
                    <div>
                      <div class="text-xs text-gray-500">Avg Revenue/Order</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.break_even_analysis?.avg_revenue_per_order) }}</div>
                    </div>
                    <div>
                      <div class="text-xs text-gray-500">Avg Cost/Order</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.break_even_analysis?.avg_cost_per_order) }}</div>
                    </div>
                  </div>
                </div>

                <!-- Cost Analysis -->
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-8">
                  <h2 class="font-semibold mb-4">Cost Analysis</h2>
                  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                      <div class="text-xs text-gray-500">Total Expenses</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.cost_analysis?.total_expenses) }}</div>
                    </div>
                    <div>
                      <div class="text-xs text-gray-500">Cost per Order</div>
                      <div class="font-bold">{{ formatTZS(profitabilityData?.cost_analysis?.cost_per_order) }}</div>
                    </div>
                  </div>
                </div>

                <!-- Revenue by Service -->
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-8">
                  <h2 class="font-semibold mb-4">Revenue by Service</h2>
                  <table class="min-w-full text-sm">
                    <thead>
                      <tr>
                        <th class="text-left p-2">Service</th>
                        <th class="text-right p-2">Total Revenue</th>
                        <th class="text-right p-2">Order Count</th>
                        <th class="text-right p-2">Avg Revenue/Order</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in profitabilityData?.revenue_by_service ?? []" :key="item.service_name">
                        <td class="p-2">{{ item.service_name }}</td>
                        <td class="p-2 text-right">{{ formatTZS(item.total_revenue) }}</td>
                        <td class="p-2 text-right">{{ item.order_count }}</td>
                        <td class="p-2 text-right">{{ formatTZS(item.avg_revenue_per_order) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Expense Analysis -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                  <div class="bg-white rounded shadow p-4">
                    <h2 class="font-semibold mb-4">Expense Breakdown</h2>
                    <div class="space-y-2">
                      <div v-for="expense in expenseAnalysis?.by_category ?? []" :key="expense.category" class="flex justify-between items-center">
                        <span class="font-medium">{{ expense.category }}</span>
                        <span class="text-right">
                          {{ formatTZS(expense.amount) }}
                          <span class="text-xs text-gray-500">({{ (expense.percentage * 100).toFixed(1) + '%' }})</span>
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="bg-white rounded shadow p-4">
                    <h2 class="font-semibold mb-4">Expense Trends</h2>
                    <div class="space-y-2">
                      <div v-for="trend in expenseAnalysis?.trends ?? []" :key="trend.period" class="flex justify-between items-center">
                        <span class="font-medium">{{ trend.period }}</span>
                        <span class="text-right">
                          {{ formatTZS(trend.total_expenses) }}
                          <span class="text-xs ml-2" :class="trend.change <= 0 ? 'text-green-600' : 'text-red-600'">
                            ({{ trend.change >= 0 ? '+' : '' }}{{ (trend.change * 100).toFixed(1) + '%' }})
                          </span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Financial Ratios -->
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                  <h2 class="font-semibold mb-4">Financial Ratios</h2>
                  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center p-3 bg-blue-50 rounded">
                      <div class="text-lg font-bold text-blue-600">{{ financialMetrics?.current_ratio?.toFixed(2) ?? '-' }}</div>
                      <div class="text-sm text-gray-600">Current Ratio</div>
                    </div>
                    <div class="text-center p-3 bg-green-50 rounded">
                      <div class="text-lg font-bold text-green-600">{{ financialMetrics?.quick_ratio?.toFixed(2) ?? '-' }}</div>
                      <div class="text-sm text-gray-600">Quick Ratio</div>
                    </div>
                    <div class="text-center p-3 bg-purple-50 rounded">
                      <div class="text-lg font-bold text-purple-600">{{ financialMetrics?.debt_to_equity?.toFixed(2) ?? '-' }}</div>
                      <div class="text-sm text-gray-600">Debt-to-Equity</div>
                    </div>
                    <div class="text-center p-3 bg-orange-50 rounded">
                      <div class="text-lg font-bold text-orange-600">{{ financialMetrics?.asset_turnover?.toFixed(2) ?? '-' }}</div>
                      <div class="text-sm text-gray-600">Asset Turnover</div>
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
  import { ref, watch, computed } from 'vue';
  import { router } from '@inertiajs/vue3';
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import { formatTZS } from '@/utils.js';

  const props = defineProps({
    financialMetrics: Object,
    cashFlowData: Object,
    profitabilityData: Object,
    expenseAnalysis: Object,
    period: String,
  });

  const loading = ref(false);
  const selectedPeriod = ref(props.period || 'month');

  // Computed safely without modifying props
  const financialMetrics = computed(() => ({ ...props.financialMetrics }));
  const cashFlowData = computed(() => ({ ...props.cashFlowData }));
  const profitabilityData = computed(() => ({ ...props.profitabilityData }));
  const expenseAnalysis = computed(() => ({ ...props.expenseAnalysis }));

  const profitabilityLabels = {
    gross_profit: { name: 'Gross Profit', class: 'text-green-600', isPercent: false },
    gross_margin: { name: 'Gross Margin', class: 'text-blue-600', isPercent: true },
    operating_profit: { name: 'Operating Profit', class: 'text-purple-600', isPercent: false },
    operating_margin: { name: 'Operating Margin', class: 'text-orange-600', isPercent: true },
    net_profit_margin: { name: 'Net Profit Margin', class: 'text-indigo-600', isPercent: true },
  };

  watch(selectedPeriod, () => changePeriod());

  function changePeriod() {
    loading.value = true;
    router.get(route('bi.financial'), { period: selectedPeriod.value }, {
      preserveState: true,
      preserveScroll: true,
      onFinish: () => loading.value = false,
    });
  }

  function exportData() {
    router.get(route('bi.financial.export'), { period: selectedPeriod.value });
  }
  </script>
