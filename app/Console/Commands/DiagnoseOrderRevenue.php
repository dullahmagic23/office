<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderServiceEmployee;

class DiagnoseOrderRevenue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'diagnose:order-revenue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose orders with payments but no services, and service rows with invalid price or quantity.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('--- Orders with payments but NO services ---');
        $orders = Order::has('payments')->doesntHave('orderServiceEmployees')->with('client')->get();
        if ($orders->isEmpty()) {
            $this->info('None found.');
        } else {
            foreach ($orders as $order) {
                $this->line('Order ID: ' . $order->id . ', Client: ' . ($order->client->name ?? 'Unknown'));
            }
            $this->info('Total: ' . $orders->count());
        }

        $this->info('\n--- Service rows with NULL/zero price or quantity ---');
        $badOSE = OrderServiceEmployee::whereNull('price')
            ->orWhere('price', '<=', 0)
            ->orWhereNull('quantity')
            ->orWhere('quantity', '<=', 0)
            ->get();
        if ($badOSE->isEmpty()) {
            $this->info('None found.');
        } else {
            foreach ($badOSE as $ose) {
                $this->line('OSE ID: ' . $ose->id . ', Order ID: ' . $ose->order_id . ', Price: ' . $ose->price . ', Quantity: ' . $ose->quantity);
            }
            $this->info('Total: ' . $badOSE->count());
        }
    }
}
