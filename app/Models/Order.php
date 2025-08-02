<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Facades\DB;
use App\Models\Client;
use App\Models\Service;
use App\Models\Employee;
use App\Models\Bonus;
use App\Models\Expense;
use App\Models\OrderServiceEmployee;
use App\Models\Payment;
use App\Models\Invoice;

class Order extends EloquentModel
{
    protected $fillable = ['client_id', 'status', 'payment_status', 'price', 'files', 'deadline', 'priority', 'notes'];

    protected $appends = ['total_amount', 'total_paid', 'remaining_amount'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function services()
    {
        return $this->belongsToMany(Service::class, 'order_service_employee')
            ->withPivot(['employee_id', 'price', 'status','quantity'])
            ->withTimestamps();
    }
    public function orderServiceEmployees()
    {
        return $this->hasMany(OrderServiceEmployee::class);
    }
    public function bonuses()
    {
        return $this->hasMany(Bonus::class);
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'job_id');
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
    public function stationeries()
    {
        return $this->belongsToMany(\App\Models\Stationery::class, 'material_order')
            ->withPivot(['quantity'])
            ->withTimestamps();
    }

    public function documents()
    {
        return $this->morphMany(\App\Models\Document::class, 'documentable');
    }

    // Computed attributes for payment tracking
    public function getTotalAmountAttribute()
    {
        return $this->services()->sum(DB::raw('order_service_employee.price * order_service_employee.quantity'));
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->total_paid;
    }

    // Method to update payment status
    public function updatePaymentStatus()
    {
        $totalPaid = $this->total_paid;
        $totalAmount = $this->total_amount;

        if ($totalPaid >= $totalAmount) {
            $this->payment_status = 'paid';
        } elseif ($totalPaid > 0) {
            $this->payment_status = 'partially_paid';
        } else {
            $this->payment_status = 'unpaid';
        }

        $this->save();
    }

    // Check if order is fully paid
    public function isFullyPaid()
    {
        return $this->payment_status === 'paid';
    }

    // Check if order can accept more payments
    public function canAcceptPayment()
    {
        return !$this->isFullyPaid();
    }
}
