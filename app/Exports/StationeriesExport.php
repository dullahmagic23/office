<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StationeriesExport implements FromCollection, WithHeadings
{
    protected $stationeries;

    public function __construct($stationeries)
    {
        $this->stationeries = $stationeries;
    }

    public function collection()
    {
        return $this->stationeries->map(function ($stationery) {
            return [
                'ID' => $stationery->id,
                'Name' => $stationery->name,
                'Stock' => $stationery->stock,
                'Unit' => $stationery->unit ? $stationery->unit->name : '-',
                'Created At' => $stationery->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Stock', 'Unit', 'Created At'];
    }
}
