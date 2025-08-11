<template>
  <AuthenticatedLayout>
    <template #header>
      
    </template>

  <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto -mt-12">
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 -mx-4 px-4 py-6 sm:px-6 lg:px-8 mt-6">
        <div class="max-w-7xl mx-auto">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex-1">
              <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">Business Intelligence</h1>
              <p class="text-purple-100 mt-2 text-sm md:text-base">Analytics and Performance Metrics</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
              <select 
                v-model="selectedPeriod" 
                @change="updatePeriod" 
                class="appearance-none bg-white/10 text-white px-4 py-2 rounded-lg text-sm font-medium border border-white/20 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 transition-colors duration-200"
              >
                <option value="week" class="text-gray-900">This Week</option>
                <option value="month" class="text-gray-900">This Month</option>
                <option value="quarter" class="text-gray-900">This Quarter</option>
                <option value="year" class="text-gray-900">This Year</option>
              </select>
              <button 
                @click="refreshData" 
                class="inline-flex items-center px-4 py-2 bg-white text-sm font-medium rounded-lg text-purple-600 hover:bg-purple-50 focus:outline-none focus:ring-2 focus:ring-white/50 transition-colors duration-200"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Refresh Data
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- Live Metrics Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 mt-6">
        <!-- Orders Today Card -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white relative overflow-hidden group hover:shadow-lg transition-all duration-200 cursor-pointer">
          <div class="absolute right-0 top-0 -mt-4 -mr-16 opacity-30 transition-all duration-200 group-hover:opacity-40">
            <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <div class="relative">
            <div class="flex items-center justify-between mb-2">
              <p class="text-sm font-medium text-blue-100">Orders Today</p>
              <span class="flex items-center text-xs bg-blue-400/20 text-blue-100 rounded-full px-2 py-1">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                24h
              </span>
            </div>
            <div class="flex items-baseline gap-2">
              <span class="text-3xl font-bold">{{ liveMetrics.metrics?.orders_today || 0 }}</span>
              <span class="text-sm text-blue-200">orders</span>
            </div>
            <div class="mt-4 h-1 bg-blue-400/20 rounded-full overflow-hidden">
              <div class="h-1 bg-white" :style="{ width: Math.min((liveMetrics.metrics?.orders_today || 0) / 100 * 100, 100) + '%' }"></div>
            </div>
          </div>
        </div>
        <!-- Revenue Today Card -->
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-6 text-white relative overflow-hidden group hover:shadow-lg transition-all duration-200 cursor-pointer">
          <div class="absolute right-0 top-0 -mt-4 -mr-16 opacity-30 transition-all duration-200 group-hover:opacity-40">
            <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
            </svg>
          </div>
          <div class="relative">
            <div class="flex items-center justify-between mb-2">
              <p class="text-sm font-medium text-emerald-100">Revenue Today</p>
              <span class="flex items-center text-xs bg-emerald-400/20 text-emerald-100 rounded-full px-2 py-1">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                24h
              </span>
            </div>
            <div class="flex items-baseline gap-2">
              <span class="text-2xl font-bold">{{ formatTZS(liveMetrics.metrics?.revenue_today || 0) }}</span>
            </div>
            <div class="mt-4 h-1 bg-emerald-400/20 rounded-full overflow-hidden">
              <div class="h-1 bg-white" :style="{ width: Math.min((liveMetrics.metrics?.revenue_today || 0) / 1000000 * 100, 100) + '%' }"></div>
            </div>
          </div>
        </div>

        <!-- Pending Orders Card -->
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl p-6 text-white relative overflow-hidden group hover:shadow-lg transition-all duration-200 cursor-pointer">
          <div class="absolute right-0 top-0 -mt-4 -mr-16 opacity-30 transition-all duration-200 group-hover:opacity-40">
            <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="relative">
            <div class="flex items-center justify-between mb-2">
              <p class="text-sm font-medium text-amber-100">Pending Orders</p>
              <span class="flex items-center text-xs bg-amber-400/20 text-amber-100 rounded-full px-2 py-1">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Active
              </span>
            </div>
            <div class="flex items-baseline gap-2">
              <span class="text-3xl font-bold">{{ liveMetrics.metrics?.pending_orders || 0 }}</span>
              <span class="text-sm text-amber-200">orders</span>
            </div>
            <div class="mt-4 h-1 bg-amber-400/20 rounded-full overflow-hidden">
              <div class="h-1 bg-white" :style="{ width: Math.min((liveMetrics.metrics?.pending_orders || 0) / 50 * 100, 100) + '%' }"></div>
            </div>
          </div>
        </div>

        <!-- Overdue Payments Card -->
        <div class="bg-gradient-to-br from-rose-500 to-rose-600 rounded-xl p-6 text-white relative overflow-hidden group hover:shadow-lg transition-all duration-200 cursor-pointer">
          <div class="absolute right-0 top-0 -mt-4 -mr-16 opacity-30 transition-all duration-200 group-hover:opacity-40">
            <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
          </div>
          <div class="relative">
            <div class="flex items-center justify-between mb-2">
              <p class="text-sm font-medium text-rose-100">Overdue Payments</p>
              <span class="flex items-center text-xs bg-rose-400/20 text-rose-100 rounded-full px-2 py-1">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Attention
              </span>
            </div>
            <div class="flex items-baseline gap-2">
              <span class="text-3xl font-bold">{{ liveMetrics.metrics?.overdue_payments || 0 }}</span>
              <span class="text-sm text-rose-200">payments</span>
            </div>
            <div class="mt-4 h-1 bg-rose-400/20 rounded-full overflow-hidden">
              <div class="h-1 bg-white" :style="{ width: Math.min((liveMetrics.metrics?.overdue_payments || 0) / 20 * 100, 100) + '%' }"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Alerts Section -->
      <div v-if="flatAlerts.length" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 mb-6 overflow-hidden">
        <div class="border-b border-gray-100 dark:border-gray-700 p-4 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">System Alerts</h2>
          </div>
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
            {{ flatAlerts.length }} Active
          </span>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
          <div 
            v-for="alert in flatAlerts" 
            :key="alert.id || alert.timestamp" 
            class="p-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700/50"
          >
            <div class="flex items-start space-x-3">
              <div class="flex-shrink-0">
                <span :class="[
                  'inline-flex items-center justify-center w-8 h-8 rounded-full',
                  {
                    'bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-300': alert.level === 'critical',
                    'bg-yellow-100 text-yellow-600 dark:bg-yellow-900 dark:text-yellow-300': alert.level === 'warning',
                    'bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300': alert.level === 'info'
                  }
                ]">
                  <svg v-if="alert.level === 'critical'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                  </svg>
                  <svg v-else-if="alert.level === 'warning'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </span>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-sm font-medium text-gray-900 dark:text-white">
                  {{ alert.message }}
                </div>
                <div class="mt-1 flex items-center gap-4">
                  <span :class="[
                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                    {
                      'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': alert.level === 'critical',
                      'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': alert.level === 'warning',
                      'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': alert.level === 'info'
                    }
                  ]">
                    {{ alert.level }}
                  </span>
                  <span class="text-xs text-gray-500 dark:text-gray-400">
                    {{ formatDate(alert.timestamp) }}
                  </span>
                </div>
              </div>
              <div class="flex-shrink-0">
                <button class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                  <span class="sr-only">Dismiss</span>
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div v-else class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 mb-6">
        <div class="text-center">
          <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No Active Alerts</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            All systems are operating normally.
          </p>
        </div>
      </div>

      <!-- Activity Feed -->
      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 mb-6 overflow-hidden">
        <div class="border-b border-gray-100 dark:border-gray-700 p-4 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h2>
          </div>
          <div class="flex items-center gap-2">
            <button class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
              <span class="sr-only">Filter</span>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
              </svg>
            </button>
            <button class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
              <span class="sr-only">Refresh</span>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
            </button>
          </div>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
          <div 
            v-for="activity in activities" 
            :key="activity.id" 
            class="p-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700/50"
          >
            <div class="flex items-start space-x-4">
              <div class="flex-shrink-0">
                <span :class="[
                  'inline-flex items-center justify-center w-10 h-10 rounded-full',
                  {
                    'bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300': activity.type === 'order',
                    'bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300': activity.type === 'payment',
                    'bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-300': activity.type === 'notification'
                  }
                ]">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path v-if="activity.type === 'order'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    <path v-else-if="activity.type === 'payment'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                  </svg>
                </span>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-sm font-medium text-gray-900 dark:text-white">
                  {{ activity.description }}
                </div>
                <div class="mt-1 flex items-center gap-4">
                  <span :class="[
                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                    {
                      'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': activity.type === 'order',
                      'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': activity.type === 'payment',
                      'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200': activity.type === 'notification'
                    }
                  ]">
                    {{ activity.type }}
                  </span>
                  <time class="text-xs text-gray-500 dark:text-gray-400">
                    {{ formatDate(activity.timestamp) }}
                  </time>
                </div>
              </div>
              <button class="flex-shrink-0 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                <span class="sr-only">View details</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
        
        <div v-if="activities.length === 0" class="p-12 text-center">
          <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No activity yet</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            New activities will appear here as they occur.
          </p>
        </div>
      </div>

      <!-- Analytics Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
  <BICard accent="blue" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z"/>
            </svg>
            Client Insights
          </h3>
          <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div class="text-center p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                <p class="text-2xl font-bold text-blue-600">{{ clientInsights.segments?.vip?.length || 0 }}</p>
                <p class="text-sm text-gray-600">VIP Clients</p>
              </div>
              <div class="text-center p-3 bg-green-50 dark:bg-green-900 rounded-lg">
                <p class="text-2xl font-bold text-green-600">{{ clientInsights.segments?.regular?.length || 0 }}</p>
                <p class="text-sm text-gray-600">Regular Clients</p>
              </div>
            </div>
            <div class="text-center p-3 bg-red-50 dark:bg-red-900 rounded-lg">
              <p class="text-2xl font-bold text-red-600">{{ clientInsights.atRiskClients?.length || 0 }}</p>
              <p class="text-sm text-gray-600">At Risk Clients</p>
            </div>
          </div>
        </BICard>

        <!-- Revenue Insights -->
  <BICard accent="green" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
            </svg>
            Revenue Insights
          </h3>
          <div class="space-y-4">
            <div class="text-center p-3 bg-green-50 dark:bg-green-900 rounded-lg">
              <p class="text-2xl font-bold text-green-600">
                {{ revenueData && revenueData.total_revenue != null ? formatTZS(Number(revenueData.total_revenue)) : '-' }}
              </p>
              <p class="text-sm text-gray-600">Total Revenue</p>
            </div>
            <div class="text-center p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
              <p class="text-2xl font-bold text-blue-600">{{ revenueData && typeof revenueData.growth_rate === 'number' ? (revenueData.growth_rate * 100).toFixed(1) + '%' : '-' }}</p>
              <p class="text-sm text-gray-600">Growth Rate</p>
            </div>
          </div>
        </BICard>

        <!-- Employee Insights -->
  <BICard accent="purple" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Employee Insights
          </h3>
          <div class="space-y-4">
            <div class="text-center p-3 bg-purple-50 dark:bg-purple-900 rounded-lg">
              <p class="text-2xl font-bold text-purple-600">{{ employeeInsights.topPerformers?.length || 0 }}</p>
              <p class="text-sm text-gray-600">Top Performers</p>
            </div>
            <div class="text-center p-3 bg-yellow-50 dark:bg-yellow-900 rounded-lg">
              <p class="text-2xl font-bold text-yellow-600">{{ employeeInsights.workloadDistribution?.length || 0 }}</p>
              <p class="text-sm text-gray-600">Active Employees</p>
            </div>
          </div>
        </BICard>

        <!-- Financial Insights -->
  <BICard accent="red" class="hover:shadow-md transition-shadow duration-200">
          <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Financial Insights
          </h3>
          <div class="space-y-4">
            <div class="text-center p-3 bg-red-50 dark:bg-red-900 rounded-lg">
              <p class="text-2xl font-bold text-red-600">
                {{ formatTZS(financialInsights.cashFlowMetrics?.accounts_receivable?.outstanding_amount || 0) }}
              </p>
              <p class="text-sm text-gray-600">Outstanding Receivables</p>
            </div>
            <div class="text-center p-3 bg-green-50 dark:bg-green-900 rounded-lg">
              <p class="text-2xl font-bold text-green-600">
                {{ financialInsights.cashFlowMetrics?.payment_collection_rate?.toFixed(1) || 0 }}%
              </p>
              <p class="text-sm text-gray-600">Collection Rate</p>
            </div>
          </div>
        </BICard>
      </div>

      <!-- Quick Actions Polished -->
  <BICard class="mt-8">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          Quick Actions
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <Link :href="route('bi.clients')" class="p-4 border rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900 transition flex items-center gap-3 group">
            <svg class="w-8 h-8 text-blue-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2a4 4 0 10-8 0 4 4 0 008 0z"/>
            </svg>
            <div>
              <p class="font-medium">Client Analytics</p>
              <p class="text-sm text-gray-600">View detailed client insights</p>
            </div>
          </Link>
    <Link :href="route('bi.revenue')" class="p-4 border rounded-lg hover:bg-green-50 dark:hover:bg-green-900 transition flex items-center gap-3 group">
            <svg class="w-8 h-8 text-green-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6a2 2 0 012-2h12a2 2 0 012 2v8c0 2.21-3.582 4-8 4z"/>
            </svg>
            <div>
              <p class="font-medium">Revenue Analytics</p>
              <p class="text-sm text-gray-600">Forecast and trends</p>
            </div>
          </Link>
    <Link :href="route('bi.custom-reports')" class="p-4 border rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900 transition flex items-center gap-3 group">
            <svg class="w-8 h-8 text-purple-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <div>
              <p class="font-medium">Custom Reports</p>
              <p class="text-sm text-gray-600">Build your own reports</p>
            </div>
          </Link>
        </div>
      </BICard>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatTZS } from '@/utils.js';
import BICard from '@/Components/BICard.vue';

const props = defineProps({
  liveMetrics: Object,
  clientInsights: Object,
  revenueData: Object,
  employeeInsights: Object,
  financialInsights: Object,
  operationalInsights: Object,
  activities: {
    type: Array,
    default: () => []
  },
  period: String
});

const selectedPeriod = ref(props.period || 'month');

const updatePeriod = () => {
  router.get(route('bi.dashboard'), { period: selectedPeriod.value }, { preserveState: true });
};

const refreshData = () => {
  router.reload();
};

const getAlertClasses = (level) => {
  switch (level) {
    case 'critical':
      return 'bg-red-50 border-red-400';
    case 'warning':
      return 'bg-yellow-50 border-yellow-400';
    case 'info':
      return 'bg-blue-50 border-blue-400';
    default:
      return 'bg-gray-50 border-gray-400';
  }
};

const getAlertTextClasses = (level) => {
  switch (level) {
    case 'critical':
      return 'text-red-800';
    case 'warning':
      return 'text-yellow-800';
    case 'info':
      return 'text-blue-800';
    default:
      return 'text-gray-800';
  }
};

const alertTextColorMap = {
  critical: 'text-red-700',
  warning: 'text-yellow-700',
  info: 'text-blue-700',
  default: 'text-gray-700'
};
const getAlertTextColor = (level) => alertTextColorMap[level] || alertTextColorMap.default;

const alertBorderColorMap = {
  critical: 'border-red-400 bg-red-50',
  warning: 'border-yellow-400 bg-yellow-50',
  info: 'border-blue-400 bg-blue-50',
  default: 'border-gray-400 bg-gray-50'
};
const getAlertContainerClass = (level) => alertBorderColorMap[level] || alertBorderColorMap.default;

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString();
};

// Flatten alerts if grouped by level
const flatAlerts = computed(() => {
  const alerts = props.liveMetrics?.alerts;
  if (Array.isArray(alerts)) return alerts;
  if (typeof alerts === 'object' && alerts !== null) {
    return Object.values(alerts).flat();
  }
  return [];
});

onMounted(() => {
  // Auto-refresh data every 5 minutes
  setInterval(() => {
    refreshData();
  }, 5 * 60 * 1000);
});
</script>
