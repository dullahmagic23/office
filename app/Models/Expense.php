<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use App\Models\Order;

class Expense extends EloquentModel
{
    protected $fillable = ['type', 'amount', 'date', 'job_id', 'description', 'purchase_id'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'job_id');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
}
