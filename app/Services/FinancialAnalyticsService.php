<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinancialAnalyticsService
{
    /**
     * Get comprehensive cash flow metrics
     */
    public function getCashFlowMetrics($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        return [
            'accounts_receivable' => $this->getAccountsReceivable($startDate),
            'payment_collection_rate' => $this->getCollectionRate($startDate),
            'average_payment_time' => $this->getAveragePaymentTime($startDate),
            'cash_flow_forecast' => $this->getCashFlowForecast($period),
            'cash_flow_statement' => $this->getCashFlowStatement($startDate),
            'outstanding_invoices' => $this->getOutstandingInvoices($startDate)
        ];
    }

    /**
     * Get profitability analysis
     */
    public function getProfitabilityAnalysis($period = 'month')
    {
        $startDate = $this->getStartDate($period);

        // Get profit margins for all services
        $profitMargins = $this->getProfitMargins($startDate);
        $costAnalysis = $this->getCostAnalysis($startDate);
        $breakEvenAnalysis = $this->getBreakEvenAnalysis($startDate);
        $revenueByService = $this->getRevenueByService($startDate);
        $expenseCategories = $this->getExpenseCategories($startDate);

        // Calculate total revenue and profit for all services
        $totalRevenue = $profitMargins->sum('total_revenue');
        $totalProfit = $profitMargins->sum('profit');

        // For now, use totalProfit as both operating and net profit
        $operatingMargin = $totalRevenue > 0 ? $totalProfit / $totalRevenue : null;
        $netProfitMargin = $totalRevenue > 0 ? $totalProfit / $totalRevenue : null;

        return [
            'profit_margins' => $profitMargins,
            'cost_analysis' => $costAnalysis,
            'break_even_analysis' => $breakEvenAnalysis,
            'revenue_by_service' => $revenueByService,
            'expense_categories' => $expenseCategories,
            'operating_margin' => $operatingMargin,
            'net_profit_margin' => $netProfitMargin,
        ];
    }

    /**
     * Get accounts receivable
     */
    public function getAccountsReceivable($startDate = null)
    {
        // Get all orders that are not fully paid
        $query = Order::with(['payments', 'client', 'orderServiceEmployees'])
            ->where('payment_status', '!=', 'paid');

        // If date filter is provided, consider both order date and payment activity
        if ($startDate) {
            $query->where(function($q) use ($startDate) {
                $q->where('orders.created_at', '>=', $startDate)
                  ->orWhereHas('payments', function($paymentQuery) use ($startDate) {
                      $paymentQuery->where('payments.created_at', '>=', $startDate);
                  });
            });
        }

        $orders = $query->get();

        // Calculate outstanding amounts for each order
        $totalAmount = 0;
        $totalPaid = 0;
        $outstanding = 0;

        foreach ($orders as $order) {
            $orderTotal = $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            });
            $orderPaid = $order->payments->sum('amount');
            $orderOutstanding = $orderTotal - $orderPaid;

            // Only include if there's actually an outstanding balance
            if ($orderOutstanding > 0) {
                $totalAmount += $orderTotal;
                $totalPaid += $orderPaid;
                $outstanding += $orderOutstanding;
            }
        }

        return [
            'total_amount' => $totalAmount,
            'total_paid' => $totalPaid,
            'outstanding_amount' => $outstanding,
            'collection_percentage' => $totalAmount > 0 ? ($totalPaid / $totalAmount) * 100 : 0,
            'aging_analysis' => $this->getAgingAnalysis($orders),
            'order_count' => $orders->count(),
            'unpaid_order_count' => $orders->filter(function($order) {
                $orderTotal = $order->orderServiceEmployees->sum(function($ose) {
                    return ($ose->price ?? 0) * ($ose->quantity ?? 1);
                });
                return ($orderTotal - $order->payments->sum('amount')) > 0;
            })->count()
        ];
    }

    /**
     * Get payment collection rate
     */
    public function getCollectionRate($startDate = null)
    {
        // Get all orders (including paid ones for collection rate calculation)
        $query = Order::with(['payments', 'orderServiceEmployees']);

        if ($startDate) {
            $query->where(function($q) use ($startDate) {
                $q->where('orders.created_at', '>=', $startDate)
                  ->orWhereHas('payments', function($paymentQuery) use ($startDate) {
                      $paymentQuery->where('payments.created_at', '>=', $startDate);
                  });
            });
        }

        $orders = $query->get();

        $totalAmount = $orders->sum(function($order) {
            return $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            });
        });
        $totalPaid = $orders->flatMap->payments->sum('amount');

        return $totalAmount > 0 ? ($totalPaid / $totalAmount) * 100 : 0;
    }

    /**
     * Get average payment time
     */
    public function getAveragePaymentTime($startDate = null)
    {
        $query = Payment::with('order');

        if ($startDate) {
            $query->where('payments.created_at', '>=', $startDate);
        }

        $payments = $query->get();

        if ($payments->count() == 0) {
            return 0;
        }

        $totalDays = $payments->sum(function ($payment) {
            $orderDate = Carbon::parse($payment->order->created_at);
            $paymentDate = Carbon::parse($payment->created_at);
            return $orderDate->diffInDays($paymentDate);
        });

        return $totalDays / $payments->count();
    }

    /**
     * Get cash flow forecast
     */
    public function getCashFlowForecast($period = 'month')
    {
        $forecast = [];
        $currentMonth = Carbon::now();

        for ($i = 1; $i <= 3; $i++) {
            $targetMonth = $currentMonth->copy()->addMonths($i);

            // Predict revenue based on historical patterns
            $predictedRevenue = $this->predictMonthlyRevenue($targetMonth);

            // Predict expenses based on historical patterns
            $predictedExpenses = $this->predictMonthlyExpenses($targetMonth);

            $forecast[] = [
                'month' => $targetMonth->format('Y-m'),
                'predicted_revenue' => $predictedRevenue,
                'predicted_expenses' => $predictedExpenses,
                'net_cash_flow' => $predictedRevenue - $predictedExpenses,
                'cumulative_cash_flow' => 0 // Will be calculated after
            ];
        }

        // Calculate cumulative cash flow
        $cumulative = 0;
        foreach ($forecast as &$month) {
            $cumulative += $month['net_cash_flow'];
            $month['cumulative_cash_flow'] = $cumulative;
        }

        return $forecast;
    }

    /**
     * Get cash flow statement
     */
    public function getCashFlowStatement($startDate = null)
    {
        $query = Order::with(['payments', 'orderServiceEmployees']);
        $expenseQuery = Expense::query();

        if ($startDate) {
            $query->where('orders.created_at', '>=', $startDate);
            $expenseQuery->where('expenses.date', '>=', $startDate);
        }

        $orders = $query->get();
        $expenses = $expenseQuery->get();

        $totalRevenue = $orders->sum(function($order) {
            return $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            });
        });
        $totalPayments = $orders->flatMap->payments->sum('amount');
        $totalExpenses = $expenses->sum('amount');

        return [
            'operating_activities' => [
                'revenue' => $totalRevenue,
                'payments_received' => $totalPayments,
                'expenses' => $totalExpenses,
                'net_operating_cash_flow' => $totalPayments - $totalExpenses
            ],
            'investing_activities' => [
                'equipment_purchases' => $expenses->where('type', 'equipment')->sum('amount'),
                'net_investing_cash_flow' => -$expenses->where('type', 'equipment')->sum('amount')
            ],
            'financing_activities' => [
                'net_financing_cash_flow' => 0 // Would include loans, investments, etc.
            ],
            'net_cash_flow' => $totalPayments - $totalExpenses
        ];
    }

    /**
     * Get outstanding invoices
     */
    public function getOutstandingInvoices($startDate = null)
    {
        $query = Order::with(['payments', 'client', 'orderServiceEmployees'])
            ->where('payment_status', '!=', 'paid');

        if ($startDate) {
            $query->where(function($q) use ($startDate) {
                $q->where('orders.created_at', '>=', $startDate)
                  ->orWhereHas('payments', function($paymentQuery) use ($startDate) {
                      $paymentQuery->where('payments.created_at', '>=', $startDate);
                  });
            });
        }

        $orders = $query->get();

        return $orders->map(function ($order) {
            $orderTotal = $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            });
            $totalPaid = $order->payments->sum('amount');
            $outstanding = $orderTotal - $totalPaid;
            $daysOutstanding = Carbon::parse($order->created_at)->diffInDays(now());

            return [
                'order' => $order,
                'client' => $order->client,
                'total_amount' => $orderTotal,
                'amount_paid' => $totalPaid,
                'outstanding_amount' => $outstanding,
                'days_outstanding' => $daysOutstanding,
                'payment_status' => $order->payment_status
            ];
        })->filter(function ($item) {
            return $item['outstanding_amount'] > 0;
        })->sortByDesc('outstanding_amount');
    }

        /**
     * Update order prices based on payments (for orders with null prices)
     */
    public function updateOrderPricesFromPayments()
    {
        $orders = Order::with('payments')->whereNull('price')->get();
        $updatedCount = 0;
        $totalUpdated = 0;
        $details = [];

        foreach ($orders as $order) {
            $totalPayments = $order->payments->sum('amount');

            if ($totalPayments > 0) {
                $oldPrice = $order->price;
                $order->price = $totalPayments;
                $order->save();
                $updatedCount++;
                $totalUpdated += $totalPayments;

                $details[] = [
                    'order_id' => $order->id,
                    'client_name' => $order->client->name ?? 'Unknown',
                    'old_price' => $oldPrice,
                    'new_price' => $totalPayments,
                    'payment_count' => $order->payments->count(),
                    'total_payments' => $totalPayments
                ];
            } else {
                $details[] = [
                    'order_id' => $order->id,
                    'client_name' => $order->client->name ?? 'Unknown',
                    'old_price' => $order->price,
                    'new_price' => null,
                    'payment_count' => 0,
                    'total_payments' => 0,
                    'note' => 'No payments found - price not updated'
                ];
            }
        }

        return [
            'orders_updated' => $updatedCount,
            'total_amount_updated' => $totalUpdated,
            'orders_processed' => $orders->count(),
            'details' => $details
        ];
    }

    /**
     * Get detailed outstanding receivables for debugging
     */
    public function getDetailedOutstandingReceivables($startDate = null)
    {
        // Debug: Get ALL orders first to see what we're working with
        $allOrders = Order::with(['payments', 'client', 'orderServiceEmployees'])->get();

        $debugInfo = [
            'total_orders_in_system' => $allOrders->count(),
            'orders_by_payment_status' => $allOrders->groupBy('payment_status')->map->count(),
            'orders_with_payments' => $allOrders->filter(function($order) {
                return $order->payments->count() > 0;
            })->count(),
            'orders_without_payments' => $allOrders->filter(function($order) {
                return $order->payments->count() == 0;
            })->count(),
            'total_order_value' => $allOrders->sum(function($order) {
                return $order->orderServiceEmployees->sum(function($ose) {
                    return ($ose->price ?? 0) * ($ose->quantity ?? 1);
                });
            }),
            'total_payments_value' => $allOrders->flatMap->payments->sum('amount'),
            'orders_with_null_price' => $allOrders->filter(function($order) {
                return $order->price === null;
            })->count(),
            'orders_with_zero_price' => $allOrders->filter(function($order) {
                return $order->price === 0;
            })->count(),
        ];

        // Get all orders that are not fully paid
        $query = Order::with(['payments', 'client', 'orderServiceEmployees'])
            ->where('payment_status', '!=', 'paid');

        if ($startDate) {
            $query->where(function($q) use ($startDate) {
                $q->where('orders.created_at', '>=', $startDate)
                  ->orWhereHas('payments', function($paymentQuery) use ($startDate) {
                      $paymentQuery->where('payments.created_at', '>=', $startDate);
                  });
            });
        }

        $orders = $query->get();

        $detailedData = [];
        $totalOutstanding = 0;

        foreach ($orders as $order) {
            $orderTotal = $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            });
            $orderPaid = $order->payments->sum('amount');
            $orderOutstanding = $orderTotal - $orderPaid;

            // Include ALL orders in detailed data for debugging, not just those with outstanding > 0
            $detailedData[] = [
                'order_id' => $order->id,
                'client_name' => $order->client->name ?? 'Unknown',
                'order_date' => $order->created_at->format('Y-m-d'),
                'total_amount' => $orderTotal,
                'amount_paid' => $orderPaid,
                'outstanding_amount' => $orderOutstanding,
                'payment_status' => $order->payment_status,
                'days_outstanding' => Carbon::parse($order->created_at)->diffInDays(now()),
                'has_outstanding' => $orderOutstanding > 0,
                'payments' => $order->payments->map(function($payment) {
                    return [
                        'amount' => $payment->amount,
                        'date' => $payment->created_at->format('Y-m-d'),
                        'method' => $payment->paymentMethod->name ?? 'Unknown'
                    ];
                })
            ];

            if ($orderOutstanding > 0) {
                $totalOutstanding += $orderOutstanding;
            }
        }

        return [
            'debug_info' => $debugInfo,
            'filtered_orders_count' => $orders->count(),
            'total_outstanding' => $totalOutstanding,
            'order_count' => count($detailedData),
            'detailed_orders' => $detailedData,
            'date_filter_applied' => $startDate ? $startDate->format('Y-m-d') : 'none'
        ];
    }

    /**
     * Get profit margins by service
     */
    public function getProfitMargins($startDate = null)
    {
        $query = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->join('services', 'order_service_employee.service_id', '=', 'services.id');

        if ($startDate) {
            $query->where('orders.created_at', '>=', $startDate);
        }

        $serviceData = $query->selectRaw('
                services.name as service_name,
                SUM(order_service_employee.price * order_service_employee.quantity) as total_revenue,
                COUNT(*) as order_count
            ')
            ->groupBy('services.id', 'services.name')
            ->get();

        return $serviceData->map(function ($service) {
            // Estimate costs (60% of revenue as default)
            $estimatedCosts = $service->total_revenue * 0.6;
            $profit = $service->total_revenue - $estimatedCosts;
            $profitMargin = $service->total_revenue > 0 ? ($profit / $service->total_revenue) * 100 : 0;

            return [
                'service_name' => $service->service_name,
                'total_revenue' => $service->total_revenue,
                'estimated_costs' => $estimatedCosts,
                'profit' => $profit,
                'profit_margin' => $profitMargin,
                'order_count' => $service->order_count
            ];
        })->sortByDesc('profit_margin');
    }

    /**
     * Get cost analysis
     */
    public function getCostAnalysis($startDate = null)
    {
        $query = Expense::query();

        if ($startDate) {
            $query->where('expenses.date', '>=', $startDate);
        }

        $expenses = $query->get();

        $totalExpenses = $expenses->sum('amount');
        $expenseByType = $expenses->groupBy('type')->map(function ($group) {
            return [
                'total' => $group->sum('amount'),
                'count' => $group->count(),
                'average' => $group->avg('amount')
            ];
        });

        return [
            'total_expenses' => $totalExpenses,
            'expense_by_type' => $expenseByType,
            'expense_trends' => $this->getExpenseTrends($startDate),
            'cost_per_order' => $this->getCostPerOrder($startDate)
        ];
    }

    /**
     * Get break-even analysis
     */
    public function getBreakEvenAnalysis($startDate = null)
    {
        $query = Order::with(['payments', 'orderServiceEmployees']);
        $expenseQuery = Expense::query();

        if ($startDate) {
            $query->where('orders.created_at', '>=', $startDate);
            $expenseQuery->where('expenses.date', '>=', $startDate);
        }

        $orders = $query->get();
        $expenses = $expenseQuery->get();

        $totalRevenue = $orders->sum(function($order) {
            return $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            });
        });
        $totalExpenses = $expenses->sum('amount');
        $totalOrders = $orders->count();

        if ($totalOrders == 0) {
            return [
                'break_even_point' => 0,
                'contribution_margin' => 0,
                'fixed_costs' => 0,
                'variable_costs' => 0
            ];
        }

        $avgRevenuePerOrder = $totalRevenue / $totalOrders;
        $avgCostPerOrder = $totalExpenses / $totalOrders;
        $contributionMargin = $avgRevenuePerOrder - $avgCostPerOrder;

        // Assume 70% of costs are fixed
        $fixedCosts = $totalExpenses * 0.7;
        $variableCosts = $totalExpenses * 0.3;

        $breakEvenPoint = $contributionMargin > 0 ? $fixedCosts / $contributionMargin : 0;

        return [
            'break_even_point' => round($breakEvenPoint),
            'contribution_margin' => $contributionMargin,
            'fixed_costs' => $fixedCosts,
            'variable_costs' => $variableCosts,
            'avg_revenue_per_order' => $avgRevenuePerOrder,
            'avg_cost_per_order' => $avgCostPerOrder
        ];
    }

    /**
     * Get revenue by service
     */
    public function getRevenueByService($startDate = null)
    {
        $query = DB::table('orders')
            ->join('order_service_employee', 'orders.id', '=', 'order_service_employee.order_id')
            ->join('services', 'order_service_employee.service_id', '=', 'services.id');

        if ($startDate) {
            $query->where('orders.created_at', '>=', $startDate);
        }

        return $query->selectRaw('
                services.name as service_name,
                SUM(order_service_employee.price * order_service_employee.quantity) as total_revenue,
                COUNT(*) as order_count,
                AVG(order_service_employee.price * order_service_employee.quantity) as avg_revenue_per_order
            ')
            ->groupBy('services.id', 'services.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    /**
     * Get expense categories
     */
    public function getExpenseCategories($startDate = null)
    {
        $query = Expense::query();

        if ($startDate) {
            $query->where('expenses.date', '>=', $startDate);
        }

        return $query->selectRaw('
                type,
                SUM(amount) as total_amount,
                COUNT(*) as count,
                AVG(amount) as avg_amount
            ')
            ->groupBy('type')
            ->orderBy('total_amount', 'desc')
            ->get();
    }

    /**
     * Get aging analysis for accounts receivable
     */
    private function getAgingAnalysis($orders)
    {
        $aging = [
            '0-30_days' => 0,
            '31-60_days' => 0,
            '61-90_days' => 0,
            'over_90_days' => 0
        ];

        foreach ($orders as $order) {
            $totalPaid = $order->payments->sum('amount');
            $outstanding = $order->orderServiceEmployees->sum(function($ose) {
                return ($ose->price ?? 0) * ($ose->quantity ?? 1);
            }) - $totalPaid;

            if ($outstanding > 0) {
                $daysOutstanding = Carbon::parse($order->created_at)->diffInDays(now());

                if ($daysOutstanding <= 30) {
                    $aging['0-30_days'] += $outstanding;
                } elseif ($daysOutstanding <= 60) {
                    $aging['31-60_days'] += $outstanding;
                } elseif ($daysOutstanding <= 90) {
                    $aging['61-90_days'] += $outstanding;
                } else {
                    $aging['over_90_days'] += $outstanding;
                }
            }
        }

        return $aging;
    }

    /**
     * Predict monthly revenue
     */
    private function predictMonthlyRevenue($targetMonth)
    {
        // Simple prediction based on historical average
        $historicalRevenue = DB::table('orders')
            ->selectRaw('SUM(price) as total_revenue')
            ->whereRaw('DATE_FORMAT(orders.created_at, "%Y-%m") = ?', [$targetMonth->format('Y-m')])
            ->first();

        return $historicalRevenue->total_revenue ?? 0;
    }

    /**
     * Predict monthly expenses
     */
    private function predictMonthlyExpenses($targetMonth)
    {
        // Simple prediction based on historical average
        $historicalExpenses = DB::table('expenses')
            ->selectRaw('SUM(amount) as total_expenses')
            ->whereRaw('DATE_FORMAT(expenses.date, "%Y-%m") = ?', [$targetMonth->format('Y-m')])
            ->first();

        return $historicalExpenses->total_expenses ?? 0;
    }

    /**
     * Get expense trends
     */
    private function getExpenseTrends($startDate = null)
    {
        $query = DB::table('expenses');

        if ($startDate) {
            $query->where('expenses.date', '>=', $startDate);
        }

        return $query->selectRaw('
                DATE_FORMAT(expenses.date, "%Y-%m") as month,
                SUM(amount) as total_expenses,
                COUNT(*) as expense_count
            ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Get cost per order
     */
    private function getCostPerOrder($startDate = null)
    {
        $expenseQuery = Expense::query();
        $orderQuery = Order::query();

        if ($startDate) {
            $expenseQuery->where('expenses.date', '>=', $startDate);
            $orderQuery->where('orders.created_at', '>=', $startDate);
        }

        $totalExpenses = $expenseQuery->sum('amount');
        $totalOrders = $orderQuery->count();

        return $totalOrders > 0 ? $totalExpenses / $totalOrders : 0;
    }

    /**
     * Get start date based on period
     */
    private function getStartDate($period)
    {
        switch ($period) {
            case 'week':
                return Carbon::now()->subWeek();
            case 'month':
                return Carbon::now()->subMonth();
            case 'quarter':
                return Carbon::now()->subQuarter();
            case 'year':
                return Carbon::now()->subYear();
            default:
                return null;
        }
    }
}
