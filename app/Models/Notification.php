<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    // No need to redefine fillable/casts/relationships, as DatabaseNotification handles the new structure
}
