<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use App\Models\Category;
use App\Models\Order;

class Service extends EloquentModel
{

    protected $guarded = [];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_service_employee')
            ->withPivot(['employee_id', 'price', 'status','quantity'])
            ->withTimestamps();
    }

    public function materials()
    {
        return $this->belongsToMany(\App\Models\Material::class);
    }
    public function employees()
    {
        return $this->belongsToMany(\App\Models\Employee::class);
    }
    // For materials: $this->belongsToMany(Material::class) (to be added if needed)
}
