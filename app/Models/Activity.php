<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log an activity.
     * @param array $params ['user' => User|null, 'action' => string, 'description' => string|null, 'subject' => Model|null, 'request' => Request|null]
     */
    public static function log(array $params)
    {
        $user = $params['user'] ?? (Auth::check() ? Auth::user() : null);
        $subject = $params['subject'] ?? null;
        $request = $params['request'] ?? request();
        static::create([
            'user_id' => $user?->id,
            'action' => $params['action'],
            'description' => $params['description'] ?? null,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->id,
            'ip_address' => $request?->ip(),
        ]);
    }
}
