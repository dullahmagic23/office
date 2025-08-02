<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use App\Models\Employee;
use App\Models\Order;

class Bonus extends EloquentModel
{
    protected $fillable = ['employee_id', 'type', 'amount', 'date', 'order_id'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payrolls()
    {
        return $this->belongsToMany(Payroll::class, 'payroll_bonus');
    }
}
