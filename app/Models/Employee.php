<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\Notifiable;
use App\Models\Order;
use App\Models\Payroll;
use App\Models\Bonus;
use App\Models\OrderServiceEmployee;

class Employee extends EloquentModel
{
    use Notifiable;
    protected $fillable = ['name', 'role', 'department', 'phone', 'email'];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_service_employee')
            ->withPivot(['service_id', 'price', 'status'])
            ->withTimestamps();
    }
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
    public function bonuses()
    {
        return $this->hasMany(Bonus::class);
    }
    public function services()
    {
        return $this->belongsToMany(\App\Models\Service::class);
    }
    public function orderServiceEmployees()
    {
        return $this->hasMany(OrderServiceEmployee::class);
    }


    public function messages(): MorphMany
    {
        return $this->morphMany(Message::class, 'messageable');
    }

    /**
     * Get the user account associated with the employee.
     */
        /**
     * Get the user account associated with the employee.
     */
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
}
