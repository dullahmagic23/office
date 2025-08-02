<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function collection()
    {
        return $this->orders->map(function ($order) {
            return [
                'ID' => $order->id,
                'Client' => $order->client ? $order->client->name : '-',
                'Amount' => $order->price,
                'Date' => $order->created_at,
                'Status' => $order->status,
                'Payment Status' => $order->payment_status,
                'Notes' => $order->notes,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Client', 'Amount', 'Date', 'Status', 'Payment Status', 'Notes'];
    }
}
