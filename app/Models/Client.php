<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\Notifiable;
use App\Models\Order;

class Client extends EloquentModel
{
    use HasFactory, Notifiable;

    protected $fillable = ['user_id', 'name', 'phone'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the user account associated with the client.
     */
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function messages(): MorphMany
    {
        return $this->morphMany(Message::class, 'messageable');
    }
}
