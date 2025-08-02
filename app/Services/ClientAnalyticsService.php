<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClientAnalyticsService
{
    /**
     * Segment clients by value and behavior
     */
    public function segmentClients()
    {
        $clients = Client::with(['orders.payments'])->get();

        $segments = [
            'vip' => collect(),
            'regular' => collect(),
            'occasional' => collect(),
            'at_risk' => collect(),
            'inactive' => collect()
        ];

        foreach ($clients as $client) {
            $totalRevenue = DB::table('orders')
                ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
                ->where('orders.client_id', $client->id)
                ->sum(DB::raw('order_service_employee.price * order_service_employee.quantity'));
            $orderCount = $client->orders->count();
            $lastOrderDate = $client->orders->max('created_at');
            $avgOrderValue = $orderCount > 0 ? $totalRevenue / $orderCount : 0;
            $paymentRate = $this->calculatePaymentRate($client);

            if ($totalRevenue >= 1000000 && $orderCount >= 10 && $paymentRate >= 0.8) {
                $segments['vip']->push($client);
            } elseif ($totalRevenue >= 500000 && $orderCount >= 5 && $paymentRate >= 0.7) {
                $segments['regular']->push($client);
            } elseif ($totalRevenue >= 100000 && $orderCount >= 2) {
                $segments['occasional']->push($client);
            } elseif ($lastOrderDate && $lastOrderDate->diffInDays(now()) > 90) {
                $segments['at_risk']->push($client);
            } else {
                $segments['inactive']->push($client);
            }
        }

        // Convert all segment collections to arrays with sequential keys
        foreach ($segments as $key => $segment) {
            $segments[$key] = $segment->values()->all();
        }

        return $segments;
    }

    /**
     * Calculate client lifetime value
     */
    public function calculateClientLifetimeValue($clientId): array|int
    {
        $client = Client::with(['orders.payments'])->find($clientId);

        if (!$client) return 0;

        $totalRevenue = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->where('orders.client_id', $client->id)
            ->sum(DB::raw('order_service_employee.price * order_service_employee.quantity'));
        $totalPayments = $client->orders->flatMap->payments->sum('amount');
        $orderCount = $client->orders->count();
        $avgOrderValue = $orderCount > 0 ? $totalRevenue / $orderCount : 0;

        // Predict future value based on historical patterns
        $monthsSinceFirstOrder = $client->orders->min('created_at')
            ? Carbon::parse($client->orders->min('created_at'))->diffInMonths(now())
            : 1;

        $monthlyAverage = $monthsSinceFirstOrder > 0 ? $totalRevenue / $monthsSinceFirstOrder : 0;
        $predictedAnnualValue = $monthlyAverage * 12;

        return [
            'total_revenue' => $totalRevenue,
            'total_payments' => $totalPayments,
            'outstanding_balance' => $totalRevenue - $totalPayments,
            'order_count' => $orderCount,
            'avg_order_value' => $avgOrderValue,
            'monthly_average' => $monthlyAverage,
            'predicted_annual_value' => $predictedAnnualValue,
            'lifetime_value' => $totalRevenue + $predictedAnnualValue
        ];
    }

    /**
     * Get client behavior patterns
     */
    public function getClientBehaviorPatterns(): array
    {
        $patterns = [
            'order_frequency' => $this->getOrderFrequencyPatterns(),
            'payment_behavior' => $this->getPaymentBehaviorPatterns(),
            'service_preferences' => $this->getServicePreferences(),
            'seasonal_patterns' => $this->getSeasonalPatterns()
        ];

        return $patterns;
    }

    /**
     * Get top clients by revenue
     */
    public function getTopClients($limit = 10)
    {
        return Client::with(['orders'])
            ->get()
            ->map(function ($client) {
                $client->total_revenue = DB::table('orders')
                    ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
                    ->where('orders.client_id', $client->id)
                    ->sum(DB::raw('order_service_employee.price * order_service_employee.quantity'));
                $client->order_count = $client->orders->count();
                $client->avg_order_value = $client->order_count > 0
                    ? $client->total_revenue / $client->order_count
                    : 0;
                return $client;
            })
            ->sortByDesc('total_revenue')
            ->take($limit)
            ->values()
            ->all();
    }

    /**
     * Get clients at risk of churning
     */
    public function getAtRiskClients(): array
    {
        $threshold = Carbon::now()->subDays(90);

        return Client::with(['orders'])
            ->get()
            ->filter(function ($client) use ($threshold) {
                $lastOrder = $client->orders->max('created_at');
                return $lastOrder && $lastOrder < $threshold;
            })
            ->map(function ($client) {
                $client->days_since_last_order = Carbon::parse($client->orders->max('created_at'))->diffInDays(now());
                $client->total_revenue = DB::table('orders')
                    ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
                    ->where('orders.client_id', $client->id)
                    ->sum(DB::raw('order_service_employee.price * order_service_employee.quantity'));
                return $client;
            })
            ->sortByDesc('total_revenue')
            ->values()
            ->all();
    }

    /**
     * Calculate payment rate for a client
     */
    private function calculatePaymentRate($client)
    {
        $totalAmount = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->where('orders.client_id', $client->id)
            ->sum(DB::raw('order_service_employee.price * order_service_employee.quantity'));
        $totalPaid = $client->orders->flatMap->payments->sum('amount');

        return $totalAmount > 0 ? $totalPaid / $totalAmount : 0;
    }

        /**
     * Get order frequency patterns
     */
    private function getOrderFrequencyPatterns()
    {
        // Get all orders for clients with multiple orders
        $orders = DB::table('orders')
            ->selectRaw('client_id, created_at')
            ->whereIn('client_id', function ($query) {
                $query->select('client_id')
                    ->from('orders')
                    ->groupBy('client_id')
                    ->havingRaw('COUNT(*) > 1');
            })
            ->orderBy('client_id')
            ->orderBy('created_at')
            ->get();

        $patterns = [];
        $currentClientId = null;
        $orderDates = [];

        foreach ($orders as $order) {
            if ($currentClientId !== $order->client_id) {
                // Process previous client
                if ($currentClientId && count($orderDates) > 0) {
                    $daysBetweenOrders = [];
                    for ($i = 1; $i < count($orderDates); $i++) {
                        $daysBetweenOrders[] = Carbon::parse($orderDates[$i])->diffInDays(Carbon::parse($orderDates[$i - 1]));
                    }

                    $patterns[] = [
                        'client_id' => $currentClientId,
                        'order_count' => count($orderDates),
                        'avg_days_between_orders' => count($daysBetweenOrders) > 0 ? array_sum($daysBetweenOrders) / count($daysBetweenOrders) : 0
                    ];
                }

                // Start new client
                $currentClientId = $order->client_id;
                $orderDates = [$order->created_at];
            } else {
                $orderDates[] = $order->created_at;
            }
        }

        // Process last client
        if ($currentClientId && count($orderDates) > 0) {
            $daysBetweenOrders = [];
            for ($i = 1; $i < count($orderDates); $i++) {
                $daysBetweenOrders[] = Carbon::parse($orderDates[$i])->diffInDays(Carbon::parse($orderDates[$i - 1]));
            }

            $patterns[] = [
                'client_id' => $currentClientId,
                'order_count' => count($orderDates),
                'avg_days_between_orders' => count($daysBetweenOrders) > 0 ? array_sum($daysBetweenOrders) / count($daysBetweenOrders) : 0
            ];
        }

        return collect($patterns);
    }

    /**
     * Get payment behavior patterns
     */
    private function getPaymentBehaviorPatterns()
    {
        return DB::table('orders')
            ->join('payments', 'orders.id', '=', 'payments.order_id')
            ->selectRaw('
                client_id,
                AVG(DATEDIFF(payments.created_at, orders.created_at)) as avg_payment_delay,
                COUNT(DISTINCT orders.id) as orders_with_payments
            ')
            ->groupBy('client_id')
            ->get();
    }

    /**
     * Get service preferences by client
     */
    private function getServicePreferences()
    {
        return DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->join('services', 'order_service_employee.service_id', '=', 'services.id')
            ->selectRaw('
                orders.client_id,
                services.name as service_name,
                COUNT(*) as service_count,
                SUM(order_service_employee.price * order_service_employee.quantity) as total_spent
            ')
            ->groupBy('orders.client_id', 'services.id', 'services.name')
            ->orderBy('total_spent', 'desc')
            ->get();
    }

    /**
     * Get seasonal patterns
     */
    private function getSeasonalPatterns()
    {
        return DB::table('orders')
            ->selectRaw('
                MONTH(created_at) as month,
                COUNT(*) as order_count,
                SUM(price) as total_revenue
            ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Get total number of clients
     */
    public function getTotalClients()
    {
        return Client::count();
    }

    /**
     * Get number of active clients (with orders in the period)
     */
    public function getActiveClients($period = 'month')
    {
        $startDate = $this->getStartDate($period);
        return Client::whereHas('orders', function($query) use ($startDate) {
            $query->where('created_at', '>=', $startDate);
        })->count();
    }

    /**
     * Get number of inactive clients (no orders in the period)
     */
    public function getInactiveClients($period = 'month')
    {
        $startDate = $this->getStartDate($period);
        return Client::whereDoesntHave('orders', function($query) use ($startDate) {
            $query->where('created_at', '>=', $startDate);
        })->count();
    }

    /**
     * Helper to get start date from period
     */
    private function getStartDate($period)
    {
        switch ($period) {
            case 'year':
                return Carbon::now()->startOfYear();
            case 'quarter':
                return Carbon::now()->firstOfQuarter();
            case 'month':
            default:
                return Carbon::now()->startOfMonth();
        }
    }
}
