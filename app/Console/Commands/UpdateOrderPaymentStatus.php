<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class UpdateOrderPaymentStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:update-payment-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update payment status for all orders based on their payments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating payment status for all orders...');

        $orders = Order::all();
        $updated = 0;

        foreach ($orders as $order) {
            $order->updatePaymentStatus();
            $updated++;

            $this->line("Updated order #{$order->id}: {$order->payment_status}");
        }

        $this->info("Successfully updated payment status for {$updated} orders.");

        return 0;
    }
}
