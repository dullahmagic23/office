<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Stationery;
use App\Models\User;
use App\Notifications\LowStockAlert;
use App\Notifications\PaymentReceived;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SendAutomatedReminders extends Command
{
    protected $signature = 'reminders:send-automated';
    protected $description = 'Send automated reminders for overdue payments and low stock';

    public function handle()
    {
        $this->sendOverduePaymentReminders();
        $this->sendLowStockReminders();
        $this->info('Automated reminders sent.');
    }

    protected function sendOverduePaymentReminders()
    {
        $overdueOrders = Order::where('payment_status', '!=', 'paid')
            ->whereNotNull('deadline')
            ->where('deadline', '<', Carbon::now())
            ->get();
        $managers = User::role('manager')->get();
        foreach ($overdueOrders as $order) {
            foreach ($managers as $manager) {
                $manager->notify(new PaymentReceived((object)[
                    'id' => null,
                    'amount' => $order->remaining_amount,
                    'order_id' => $order->id,
                    'created_at' => now(),
                    'message' => 'Order #' . $order->id . ' is overdue. Remaining: ' . number_format($order->remaining_amount, 2) . ' TZS.'
                ]));
            }
        }
    }

    protected function sendLowStockReminders()
    {
        $lowStockItems = Stationery::where('stock', '<=', DB::raw('low_stock_alert'))->get();
        $managers = User::role('manager')->get();
        foreach ($lowStockItems as $item) {
            foreach ($managers as $manager) {
                $manager->notify(new LowStockAlert($item));
            }
        }
    }
}
