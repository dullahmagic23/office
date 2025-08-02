<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Message extends Model
{
    protected $fillable = ['message', 'status','message_id', 'messageable_id', 'messageable_type'];

    public function messageable(): MorphTo
    {
        return $this->morphTo();
    }
}
