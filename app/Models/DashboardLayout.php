<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardLayout extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'layout',
    ];

    protected $casts = [
        'layout' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
