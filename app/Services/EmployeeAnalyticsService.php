<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeAnalyticsService
{
    /**
     * Get comprehensive performance metrics for all employees
     */
    public function getPerformanceMetrics($employeeId = null, $period = 'month')
    {
        $query = Employee::with(['orders' => function ($q) use ($period) {
            $this->applyPeriodFilter($q, $period);
        }]);

        if ($employeeId) {
            $query->where('id', $employeeId);
        }

        $employees = $query->get();

        return $employees->map(function ($employee) use ($period) {
            $metrics = $this->calculateEmployeeMetrics($employee, $period);
            $performanceScore = $this->calculatePerformanceScore($employee, $period);
            return [
                'employee_id' => (int) $employee->id,
                'employee_name' => $employee->name,
                'orders_completed' => (int) $metrics->orders_completed,
                'total_orders' => (int) $metrics->total_orders,
                'performance_score' => (float) $performanceScore,
                'revenue_generated' => (float) $metrics->revenue_generated,
                'avg_completion_time' => (float) $metrics->avg_completion_time,
                'productivity_score' => (float) $metrics->productivity_score,
                'completion_rate' => (float) $metrics->completion_rate,
            ];
        })->sortByDesc('performance_score')->values()->all();
    }

    /**
     * Get top performing employees
     */
    public function getTopPerformers($limit = 10, $period = 'month')
    {
        $metrics = $this->getPerformanceMetrics(null, $period);
        return array_slice($metrics, 0, $limit);
    }

    /**
     * Get employee productivity trends
     */
    public function getProductivityTrends($employeeId, $months = 6): array
    {
        $trends = [];
        $currentMonth = Carbon::now();

        for ($i = $months - 1; $i >= 0; $i--) {
            $targetMonth = $currentMonth->copy()->subMonths($i);
            $metrics = $this->calculateEmployeeMetrics(
                Employee::find($employeeId),
                'custom',
                $targetMonth->startOfMonth(),
                $targetMonth->endOfMonth()
            );

            $trends[] = [
                'month' => $targetMonth->format('Y-m'),
                'orders_completed' => (int) $metrics->orders_completed,
                'revenue_generated' => (float) $metrics->revenue_generated,
                'avg_completion_time' => (float) $metrics->avg_completion_time,
                'productivity_score' => (float) $metrics->productivity_score
            ];
        }

        return $trends;
    }

    /**
     * Get service performance analysis
     */
    public function getServicePerformanceAnalysis($period = 'month')
    {
        $services = Service::with(['orders' => function ($q) use ($period) {
            $this->applyPeriodFilter($q, $period);
        }])->get();

        return $services->map(function ($service) use ($period) {
            $orders = $service->orders;
            $totalRevenue = (float) $orders->sum('price');
            $avgCompletionTime = (float) $this->calculateAverageCompletionTime($orders);
            $profitMargin = (float) $this->calculateServiceProfitMargin($service, $period);
            $orderCount = (int) $orders->count();
            return [
                'service_id' => (int) $service->id,
                'service_name' => $service->name,
                'total_revenue' => $totalRevenue,
                'order_count' => $orderCount,
                'avg_completion_time' => $avgCompletionTime,
                'profit_margin' => $profitMargin,
                'profitability_score' => (float) $this->calculateProfitabilityScore($totalRevenue, $profitMargin, $orderCount)
            ];
        })->sortByDesc('profitability_score')->values()->all();
    }

    /**
     * Get workload distribution
     */
    public function getWorkloadDistribution($period = 'month'): array
    {
        $employees = Employee::with(['orders' => function ($q) use ($period) {
            $this->applyPeriodFilter($q, $period);
        }])->get();

        $totalOrders = $employees->sum(function ($employee) {
            return $employee->orders->count();
        });

        return $employees->map(function ($employee) use ($totalOrders) {
            $orderCount = (int) $employee->orders->count();
            $workloadPercentage = $totalOrders > 0 ? ($orderCount / $totalOrders) * 100 : 0;
            return [
                'employee_id' => (int) $employee->id,
                'employee_name' => $employee->name,
                'order_count' => $orderCount,
                'workload_percentage' => (float) $workloadPercentage,
                'workload_status' => $this->getWorkloadStatus($workloadPercentage)
            ];
        })->sortByDesc('order_count')->values()->all();
    }

    /**
     * Get quality metrics
     */
    public function getQualityMetrics($period = 'month')
    {
        $employees = Employee::with(['orders' => function ($q) use ($period) {
            $this->applyPeriodFilter($q, $period);
        }])->get();

        return $employees->map(function ($employee) use ($period) {
            $orders = $employee->orders;
            $completedOrders = $orders->where('status', 'complete')->count();
            $totalOrders = $orders->count();
            $completionRate = $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;
            return [
                'employee_id' => (int) $employee->id,
                'employee_name' => $employee->name,
                'completion_rate' => (float) $completionRate,
                'completed_orders' => (int) $completedOrders,
                'total_orders' => (int) $totalOrders,
                'quality_score' => (float) $this->calculateQualityScore($completionRate, $orders)
            ];
        })->sortByDesc('quality_score')->values()->all();
    }

    /**
     * Get performance summary
     */
    public function getPerformanceSummary($period = 'month')
    {
        $metrics = $this->getPerformanceMetrics(null, $period);
        $totalEmployees = count($metrics);
        $totalOrdersCompleted = array_sum(array_column($metrics, 'orders_completed'));
        $avgProductivity = $totalEmployees > 0 ? array_sum(array_column($metrics, 'productivity_score')) / $totalEmployees : 0;
        // If attendance_rate is not available, set to 0
        $attendanceRate = $totalEmployees > 0 && isset($metrics[0]['attendance_rate'])
            ? array_sum(array_column($metrics, 'attendance_rate')) / $totalEmployees
            : 0;

        // Top performers (top 5 by performance_score)
        $topPerformers = array_slice(
            collect($metrics)->sortByDesc('performance_score')->values()->all(),
            0, 5
        );

        // Performance distribution (e.g., 90-100%, 80-89%, ...)
        $distribution = [
            '90-100%' => 0,
            '80-89%' => 0,
            '70-79%' => 0,
            '60-69%' => 0,
            '50-59%' => 0,
            'Below 50%' => 0,
        ];
        foreach ($metrics as $m) {
            $score = $m['performance_score'] * 100;
            if ($score >= 90) $distribution['90-100%']++;
            elseif ($score >= 80) $distribution['80-89%']++;
            elseif ($score >= 70) $distribution['70-79%']++;
            elseif ($score >= 60) $distribution['60-69%']++;
            elseif ($score >= 50) $distribution['50-59%']++;
            else $distribution['Below 50%']++;
        }

        // Productivity trends (aggregate for all employees, last 6 months)
        $months = 6;
        $trends = [];
        $currentMonth = \Carbon\Carbon::now();
        for ($i = $months - 1; $i >= 0; $i--) {
            $targetMonth = $currentMonth->copy()->subMonths($i);
            $monthMetrics = $this->getPerformanceMetrics(null, 'custom');
            $avgProductivityMonth = count($monthMetrics) > 0 ? array_sum(array_column($monthMetrics, 'productivity_score')) / count($monthMetrics) : 0;
            $trends[] = [
                'month' => $targetMonth->format('Y-m'),
                'avg_productivity' => $avgProductivityMonth
            ];
        }

        return [
            'average_productivity' => (float) $avgProductivity,
            'total_orders_completed' => (int) $totalOrdersCompleted,
            'avg_productivity' => (float) $avgProductivity,
            'attendance_rate' => (float) $attendanceRate,
            'top_performers' => $topPerformers,
            'performance_distribution' => $distribution,
            'productivity_trends' => $trends,
            'productivity_by_department' => [],
            'attendance_patterns' => [],
            'overtime_analysis' => [],
            'skill_gap_analysis' => [],
            'critical_skills_needed' => [],
            'training_recommendations' => [],
        ];
    }

    /**
     * Calculate employee metrics
     */
    private function calculateEmployeeMetrics($employee, $period, $startDate = null, $endDate = null)
    {
        $orders = $employee->orders;

        if ($startDate && $endDate) {
            $orders = $orders->filter(function ($order) use ($startDate, $endDate) {
                return $order->created_at >= $startDate && $order->created_at <= $endDate;
            });
        }

        $completedOrders = $orders->where('status', 'complete');
        $totalRevenue = $orders->sum('price');
        $avgCompletionTime = $this->calculateAverageCompletionTime($orders);
        $productivityScore = $this->calculateProductivityScore($orders->count(), $totalRevenue, $avgCompletionTime);

        return (object) [
            'orders_completed' => $completedOrders->count(),
            'total_orders' => $orders->count(),
            'revenue_generated' => $totalRevenue,
            'avg_completion_time' => $avgCompletionTime,
            'productivity_score' => $productivityScore,
            'completion_rate' => $orders->count() > 0 ? ($completedOrders->count() / $orders->count()) * 100 : 0
        ];
    }

    /**
     * Calculate performance score
     */
    private function calculatePerformanceScore($employee, $period)
    {
        $metrics = $this->calculateEmployeeMetrics($employee, $period);

        // Weighted scoring system
        $completionRate = $metrics->completion_rate / 100;
        $revenueScore = min($metrics->revenue_generated / 1000000, 1); // Normalize to 1M max
        $productivityScore = $metrics->productivity_score / 100;

        return ($completionRate * 0.4) + ($revenueScore * 0.4) + ($productivityScore * 0.2);
    }

    /**
     * Calculate productivity score
     */
    private function calculateProductivityScore($orderCount, $revenue, $avgCompletionTime)
    {
        // Base score on orders completed
        $orderScore = min($orderCount / 20, 1) * 40; // Max 20 orders = 40 points

        // Revenue score
        $revenueScore = min($revenue / 500000, 1) * 40; // Max 500K = 40 points

        // Time efficiency score (faster = better)
        $timeScore = $avgCompletionTime > 0 ? max(0, (7 - $avgCompletionTime) / 7) * 20 : 20; // Max 7 days = 20 points

        return $orderScore + $revenueScore + $timeScore;
    }

    /**
     * Calculate average completion time
     */
    private function calculateAverageCompletionTime($orders)
    {
        $completedOrders = $orders->where('status', 'complete');

        if ($completedOrders->count() == 0) {
            return 0;
        }

        $totalDays = $completedOrders->sum(function ($order) {
            $createdAt = Carbon::parse($order->created_at);
            $completedAt = Carbon::parse($order->updated_at);
            return $createdAt->diffInDays($completedAt);
        });

        return $totalDays / $completedOrders->count();
    }

    /**
     * Calculate service profit margin
     */
    private function calculateServiceProfitMargin($service, $period)
    {
        // This would need actual cost data
        // For now, using a simplified calculation
        $orders = $service->orders;
        $totalRevenue = $orders->sum('price');
        $estimatedCosts = $totalRevenue * 0.6; // Assume 60% costs

        return $totalRevenue > 0 ? (($totalRevenue - $estimatedCosts) / $totalRevenue) * 100 : 0;
    }

    /**
     * Calculate profitability score
     */
    private function calculateProfitabilityScore($revenue, $profitMargin, $orderCount)
    {
        $revenueScore = min($revenue / 1000000, 1) * 50; // Max 1M = 50 points
        $marginScore = min($profitMargin / 50, 1) * 30; // Max 50% margin = 30 points
        $volumeScore = min($orderCount / 100, 1) * 20; // Max 100 orders = 20 points

        return $revenueScore + $marginScore + $volumeScore;
    }

    /**
     * Calculate quality score
     */
    private function calculateQualityScore($completionRate, $orders)
    {
        $completionScore = $completionRate * 0.7; // 70% weight on completion rate

        // Additional quality factors could be added here
        // For now, using completion rate as primary quality indicator

        return $completionScore;
    }

    /**
     * Get workload status
     */
    private function getWorkloadStatus($percentage)
    {
        if ($percentage >= 20) return 'overloaded';
        if ($percentage >= 10) return 'busy';
        if ($percentage >= 5) return 'moderate';
        return 'light';
    }

    /**
     * Apply period filter to query
     */
    private function applyPeriodFilter($query, $period)
    {
        switch ($period) {
            case 'week':
                $query->where('orders.created_at', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('orders.created_at', '>=', Carbon::now()->subMonth());
                break;
            case 'quarter':
                $query->where('orders.created_at', '>=', Carbon::now()->subQuarter());
                break;
            case 'year':
                $query->where('orders.created_at', '>=', Carbon::now()->subYear());
                break;
        }
    }
}
