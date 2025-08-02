<?php

namespace App\Exports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExpensesExport implements FromCollection, WithHeadings
{
    protected $expenses;

    public function __construct($expenses)
    {
        $this->expenses = $expenses;
    }

    public function collection()
    {
        return $this->expenses->map(function ($expense) {
            return [
                'ID' => $expense->id,
                'Type' => $expense->type,
                'Amount' => $expense->amount,
                'Date' => $expense->date,
                'Description' => $expense->description,
                'Purchase #' => $expense->purchase_id,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Type', 'Amount', 'Date', 'Description', 'Purchase #'];
    }
}
