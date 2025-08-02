<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderServiceEmployee extends Model
{
    protected $table = 'order_service_employee';
    protected $fillable = [
        'order_id',
        'service_id',
        'employee_id',
        'price',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
