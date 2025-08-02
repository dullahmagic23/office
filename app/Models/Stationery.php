<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class Stationery extends EloquentModel
{
   protected $guarded = [];

   protected $with = ['unit'];

    public function unit()
    {
        return $this->belongsTo(\App\Models\Unit::class);
    }

    public function orders()
    {
        return $this->belongsToMany(\App\Models\Order::class, 'material_order')
            ->withPivot(['quantity'])
            ->withTimestamps();
    }
}
