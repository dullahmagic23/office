<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ServicesExport implements FromCollection, WithHeadings
{
    protected $services;

    public function __construct($services)
    {
        $this->services = $services;
    }

    public function collection()
    {
        return $this->services->map(function ($service) {
            return [
                'Name' => $service->name,
                'Category' => $service->category ? $service->category->name : '',
                'Base Price' => $service->base_price,
                'Description' => $service->description,
                'Materials' => $service->materials ? $service->materials->pluck('name')->implode(', ') : '',
                'Employees' => $service->employees ? $service->employees->pluck('name')->implode(', ') : '',
                'Created At' => $service->created_at ? $service->created_at->format('Y-m-d H:i:s') : '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Category',
            'Base Price',
            'Description',
            'Materials',
            'Employees',
            'Created At',
        ];
    }
}
