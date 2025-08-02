<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Services\SmsGatewayService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendPaymentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS payment reminders to clients for
    upcoming or overdue payments.';

    /**
     * Execute the console command.
     */
    public function handle(SmsGatewayService $sms)
    {
        $now = Carbon::now();
        $reminderWindow = $now->copy()->addDays(3);
        $orders = Order::with('client')
            ->where('payment_status', '!=', 'paid')
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<=', $reminderWindow)
            ->get();
        $reminded = 0;
        foreach ($orders as $order) {
            $client = $order->client;
            if (!$client || !$client->phone) continue;
            $days = $now->diffInDays(Carbon::parse($order->deadline), false);
            if ($days < 0) {
                $msg = "Reminder: Your order #{$order->id} payment is overdue. Please pay the
                remaining amount of ".number_format($order->remaining_amount,2)." TZS.";
            } elseif ($days <= 3) {
                $msg = "Reminder: Your order #{$order->id} payment is due in {$days} day(s).
                Please pay the remaining amount of
                ".number_format($order->remaining_amount,2)." TZS.";
            } else {
                continue;
            }
            try {
                $sms->send([$client->phone], $msg);
                Log::info('Payment reminder sent', ['order_id' => $order->id, 'client_id' => $client->id, 'phone' => $client->phone]);
                $reminded++;
            } catch (\Exception $e) {
                Log::error('Failed to send payment reminder', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            }
        }
        $this->info("Payment reminders sent: {$reminded}");
        return 0;
    }
}
