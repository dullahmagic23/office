<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Employee;
use App\Models\Client;
use App\Models\Stationery;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use App\Notifications\LowStockAlert;

class LiveAnalyticsService
{
    /**
     * Get live business metrics
     */
    public function getLiveMetrics()
    {
        return [
            'orders_today' => $this->getOrdersToday(),
            'revenue_today' => $this->getRevenueToday(),
            'pending_orders' => $this->getPendingOrders(),
            'overdue_payments' => $this->getOverduePayments(),
            'active_employees' => $this->getActiveEmployees(),
            'low_stock_alerts' => $this->getLowStockAlerts(),
            'system_health' => $this->getSystemHealth()
        ];
    }

    /**
     * Get real-time alerts
     */
    public function getRealTimeAlerts()
    {
        $alerts = [];

        // Check for critical alerts
        $criticalAlerts = $this->getCriticalAlerts();
        if (!empty($criticalAlerts)) {
            $alerts['critical'] = $criticalAlerts;
        }

        // Check for warning alerts
        $warningAlerts = $this->getWarningAlerts();
        if (!empty($warningAlerts)) {
            $alerts['warning'] = $warningAlerts;
        }

        // Check for info alerts
        $infoAlerts = $this->getInfoAlerts();
        if (!empty($infoAlerts)) {
            $alerts['info'] = $infoAlerts;
        }

        return $alerts;
    }

    /**
     * Get performance threshold monitoring
     */
    public function getPerformanceThresholds()
    {
        return [
            'order_processing' => $this->checkOrderProcessingThresholds(),
            'payment_collection' => $this->checkPaymentCollectionThresholds(),
            'inventory_levels' => $this->checkInventoryThresholds(),
            'employee_performance' => $this->checkEmployeePerformanceThresholds()
        ];
    }

    /**
     * Get orders created today
     */
    public function getOrdersToday()
    {
        return Order::whereDate('orders.created_at', Carbon::today())->count();
    }

    /**
     * Get revenue generated today
     */
    public function getRevenueToday()
    {
        return DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->whereDate('orders.created_at', Carbon::today())
            ->selectRaw('SUM(order_service_employee.price * order_service_employee.quantity) as total')
            ->value('total') ?? 0;
    }

    /**
     * Get pending orders count
     */
    public function getPendingOrders()
    {
        return Order::whereIn('orders.status', ['queued', 'in_progress'])->count();
    }

    /**
     * Get overdue payments
     */
    public function getOverduePayments()
    {
        return Order::where('orders.payment_status', '!=', 'paid')
            ->whereNotNull('orders.deadline')
            ->where('orders.deadline', '<', Carbon::now())
            ->count();
    }

    /**
     * Get active employees (working on orders)
     */
    public function getActiveEmployees()
    {
        return DB::table('order_service_employee')
            ->where('status', 'in_progress')
            ->distinct('employee_id')
            ->count();
    }

    /**
     * Get low stock alerts
     */
    public function getLowStockAlerts()
    {
        $lowStockItems = Stationery::where('stock', '<=', DB::raw('low_stock_alert'))->get();
        if ($lowStockItems->count() > 0) {
            $managers = \App\Models\User::role('manager')->get();
            foreach ($lowStockItems as $item) {
                foreach ($managers as $manager) {
                    $manager->notify(new LowStockAlert($item));
                }
            }
        }
        return $lowStockItems->count();
    }

    /**
     * Get system health metrics
     */
    public function getSystemHealth()
    {
        return [
            'database_connections' => $this->checkDatabaseConnections(),
            'cache_performance' => $this->checkCachePerformance(),
            'queue_status' => $this->checkQueueStatus(),
            'last_backup' => $this->getLastBackupTime(),
            'uptime' => $this->getSystemUptime()
        ];
    }

    /**
     * Get critical alerts
     */
    private function getCriticalAlerts()
    {
        $alerts = [];

        // Check for stockouts
        $stockouts = Stationery::where('stock', 0)->get();
        foreach ($stockouts as $item) {
            $alerts[] = [
                'type' => 'stockout',
                'message' => "Critical: {$item->name} is out of stock",
                'item' => $item,
                'timestamp' => Carbon::now()
            ];
        }

        // Check for overdue payments over threshold
        $overdueThreshold = 1000000; // 1M TZS
        $overdueAmount = Order::where('orders.payment_status', '!=', 'paid')
            ->whereNotNull('orders.deadline')
            ->where('orders.deadline', '<', Carbon::now())
            ->sum('price');

        if ($overdueAmount > $overdueThreshold) {
            $alerts[] = [
                'type' => 'overdue_payments',
                'message' => "Critical: Overdue payments exceed {$overdueThreshold} TZS",
                'amount' => $overdueAmount,
                'timestamp' => Carbon::now()
            ];
        }

        // Check for system errors
        $recentErrors = $this->getRecentSystemErrors();
        if ($recentErrors > 10) {
            $alerts[] = [
                'type' => 'system_errors',
                'message' => "Critical: High number of system errors detected",
                'error_count' => $recentErrors,
                'timestamp' => Carbon::now()
            ];
        }

        return $alerts;
    }

    /**
     * Get warning alerts
     */
    private function getWarningAlerts()
    {
        $alerts = [];

        // Check for low stock warnings
        $lowStockItems = Stationery::where('stock', '<=', DB::raw('low_stock_alert'))
            ->where('stock', '>', 0)
            ->get();

        foreach ($lowStockItems as $item) {
            $alerts[] = [
                'type' => 'low_stock',
                'message' => "Warning: {$item->name} stock is low ({$item->stock} remaining)",
                'item' => $item,
                'timestamp' => Carbon::now()
            ];
        }

        // Check for slow order processing
        $slowOrders = Order::where('orders.status', 'in_progress')
            ->where('orders.created_at', '<', Carbon::now()->subDays(3))
            ->count();

        if ($slowOrders > 5) {
            $alerts[] = [
                'type' => 'slow_processing',
                'message' => "Warning: {$slowOrders} orders taking longer than 3 days",
                'count' => $slowOrders,
                'timestamp' => Carbon::now()
            ];
        }

        // Check for employee workload
        $overloadedEmployees = $this->getOverloadedEmployees();
        if ($overloadedEmployees > 0) {
            $alerts[] = [
                'type' => 'employee_overload',
                'message' => "Warning: {$overloadedEmployees} employees are overloaded",
                'count' => $overloadedEmployees,
                'timestamp' => Carbon::now()
            ];
        }

        return $alerts;
    }

    /**
     * Get info alerts
     */
    private function getInfoAlerts()
    {
        $alerts = [];

        // Check for new clients today
        $newClients = Client::whereDate('created_at', Carbon::today())->count();
        if ($newClients > 0) {
            $alerts[] = [
                'type' => 'new_clients',
                'message' => "Info: {$newClients} new clients registered today",
                'count' => $newClients,
                'timestamp' => Carbon::now()
            ];
        }

        // Check for completed orders today
        $completedOrders = Order::where('orders.status', 'complete')
            ->whereDate('orders.updated_at', Carbon::today())
            ->count();

        if ($completedOrders > 0) {
            $alerts[] = [
                'type' => 'completed_orders',
                'message' => "Info: {$completedOrders} orders completed today",
                'count' => $completedOrders,
                'timestamp' => Carbon::now()
            ];
        }

        // Check for payments received today
        $paymentsToday = Payment::whereDate('payments.created_at', Carbon::today())->sum('amount');
        if ($paymentsToday > 0) {
            $alerts[] = [
                'type' => 'payments_received',
                'message' => "Info: " . number_format($paymentsToday) . " TZS received today",
                'amount' => $paymentsToday,
                'timestamp' => Carbon::now()
            ];
        }

        return $alerts;
    }

    /**
     * Check order processing thresholds
     */
    private function checkOrderProcessingThresholds()
    {
        $today = Carbon::today();
        $ordersToday = Order::whereDate('orders.created_at', $today)->count();
        $completedToday = Order::where('orders.status', 'complete')
            ->whereDate('orders.updated_at', $today)
            ->count();

        $completionRate = $ordersToday > 0 ? ($completedToday / $ordersToday) * 100 : 0;

        return [
            'orders_created' => $ordersToday,
            'orders_completed' => $completedToday,
            'completion_rate' => $completionRate,
            'status' => $this->getThresholdStatus($completionRate, 80, 60),
            'threshold' => 80
        ];
    }

    /**
     * Check payment collection thresholds
     */
    private function checkPaymentCollectionThresholds()
    {
        $thisMonth = Carbon::now()->startOfMonth();
        $totalOrders = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->where('orders.created_at', '>=', $thisMonth)
            ->selectRaw('SUM(order_service_employee.price * order_service_employee.quantity) as total')
            ->value('total') ?? 0;
        $totalPayments = Payment::where('payments.created_at', '>=', $thisMonth)->sum('amount');

        $collectionRate = $totalOrders > 0 ? ($totalPayments / $totalOrders) * 100 : 0;

        return [
            'total_orders' => $totalOrders,
            'total_payments' => $totalPayments,
            'collection_rate' => $collectionRate,
            'status' => $this->getThresholdStatus($collectionRate, 85, 70),
            'threshold' => 85
        ];
    }

    /**
     * Check inventory thresholds
     */
    private function checkInventoryThresholds()
    {
        $totalItems = Stationery::count();
        $lowStockItems = Stationery::where('stock', '<=', DB::raw('low_stock_alert'))->count();
        $outOfStockItems = Stationery::where('stock', 0)->count();

        $lowStockPercentage = $totalItems > 0 ? ($lowStockItems / $totalItems) * 100 : 0;

        return [
            'total_items' => $totalItems,
            'low_stock_items' => $lowStockItems,
            'out_of_stock_items' => $outOfStockItems,
            'low_stock_percentage' => $lowStockPercentage,
            'status' => $this->getThresholdStatus(100 - $lowStockPercentage, 90, 80),
            'threshold' => 90
        ];
    }

    /**
     * Check employee performance thresholds
     */
    private function checkEmployeePerformanceThresholds()
    {
        $employees = Employee::count();
        $activeEmployees = $this->getActiveEmployees();
        $utilizationRate = $employees > 0 ? ($activeEmployees / $employees) * 100 : 0;

        return [
            'total_employees' => $employees,
            'active_employees' => $activeEmployees,
            'utilization_rate' => $utilizationRate,
            'status' => $this->getThresholdStatus($utilizationRate, 70, 50),
            'threshold' => 70
        ];
    }

    /**
     * Get threshold status
     */
    private function getThresholdStatus($value, $goodThreshold, $warningThreshold)
    {
        if ($value >= $goodThreshold) return 'good';
        if ($value >= $warningThreshold) return 'warning';
        return 'critical';
    }

    /**
     * Get overloaded employees
     */
    private function getOverloadedEmployees()
    {
        return DB::table('order_service_employee')
            ->select('employee_id')
            ->where('status', 'in_progress')
            ->groupBy('employee_id')
            ->havingRaw('COUNT(*) > 5')
            ->get()
            ->count();
    }

    /**
     * Get recent system errors
     */
    private function getRecentSystemErrors()
    {
        // This would integrate with your logging system
        // For now, return a placeholder
        return 0;
    }

    /**
     * Check database connections
     */
    private function checkDatabaseConnections()
    {
        try {
            DB::connection()->getPdo();
            return [
                'status' => 'healthy',
                'response_time' => $this->measureDatabaseResponseTime()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Check cache performance
     */
    private function checkCachePerformance()
    {
        $start = microtime(true);
        Cache::put('health_check', 'test', 60);
        $writeTime = microtime(true) - $start;

        $start = microtime(true);
        Cache::get('health_check');
        $readTime = microtime(true) - $start;

        return [
            'status' => 'healthy',
            'write_time' => round($writeTime * 1000, 2) . 'ms',
            'read_time' => round($readTime * 1000, 2) . 'ms'
        ];
    }

    /**
     * Check queue status
     */
    private function checkQueueStatus()
    {
        // This would check your queue system (Redis, database, etc.)
        return [
            'status' => 'healthy',
            'pending_jobs' => 0,
            'failed_jobs' => 0
        ];
    }

    /**
     * Get last backup time
     */
    private function getLastBackupTime()
    {
        // This would check your backup system
        return [
            'last_backup' => Carbon::now()->subDay(),
            'status' => 'recent'
        ];
    }

    /**
     * Get system uptime
     */
    private function getSystemUptime()
    {
        // This would get actual system uptime
        return [
            'uptime' => '99.9%',
            'last_restart' => Carbon::now()->subDays(30)
        ];
    }

    /**
     * Measure database response time
     */
    private function measureDatabaseResponseTime()
    {
        $start = microtime(true);
        DB::select('SELECT 1');
        return round((microtime(true) - $start) * 1000, 2) . 'ms';
    }

    /**
     * Clear cache for live metrics
     */
    public function clearLiveMetricsCache()
    {
        Cache::forget('orders_today');
        Cache::forget('revenue_today');
        Cache::forget('pending_orders');
        Cache::forget('overdue_payments');
        Cache::forget('active_employees');
        Cache::forget('low_stock_alerts');
    }

    /**
     * Get real-time dashboard data
     */
    public function getRealTimeDashboard()
    {
        return [
            'metrics' => $this->getLiveMetrics(),
            'alerts' => $this->getRealTimeAlerts(),
            'thresholds' => $this->getPerformanceThresholds(),
            'last_updated' => Carbon::now()
        ];
    }
}
