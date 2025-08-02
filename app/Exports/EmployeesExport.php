<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    protected $employees;

    public function __construct($employees)
    {
        $this->employees = $employees;
    }

    public function collection()
    {
        return $this->employees->map(function ($employee) {
            return [
                'Name' => $employee->name,
                'Role' => $employee->role,
                'Department' => $employee->department,
                'Contact' => $employee->contact,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Role',
            'Department',
            'Contact',
        ];
    }
}
