<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use App\Models\Employee;
use App\Models\Bonus;

class Payroll extends EloquentModel
{
    protected $fillable = [
        'employee_id',
        'month',
        'salary',
        'deductions',
        'paid_amount'
    ];

    protected $appends = ['total_bonuses', 'total_amount'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function bonuses()
    {
        return $this->belongsToMany(Bonus::class, 'payroll_bonus');
    }

    public function getTotalBonusesAttribute()
    {
        return number_format($this->bonuses->sum('amount'), 2, '.', '');
    }

    public function getTotalAmountAttribute()
    {
        $salary = (float) $this->salary;
        $bonuses = (float) $this->total_bonuses;
        $deductions = (float) $this->deductions;
        return number_format($salary + $bonuses - $deductions, 2, '.', '');
    }
}
