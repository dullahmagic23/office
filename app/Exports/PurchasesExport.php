<?php

namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchasesExport implements FromCollection, WithHeadings
{
    protected $purchases;

    public function __construct($purchases)
    {
        $this->purchases = $purchases;
    }

    public function collection()
    {
        return $this->purchases->map(function ($purchase) {
            return [
                'Purchase #' => $purchase->purchase_number,
                'Type' => class_basename($purchase->purchasable_type),
                'Name' => $purchase->purchasable ? $purchase->purchasable->name : '-',
                'Date' => $purchase->purchase_date,
                'Amount' => $purchase->total_amount,
                'Status' => $purchase->status,
                'Notes' => $purchase->notes,
            ];
        });
    }

    public function headings(): array
    {
        return ['Purchase #', 'Type', 'Name', 'Date', 'Amount', 'Status', 'Notes'];
    }
}
