<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use App\Models\Service;

class Material extends EloquentModel
{
    // For services: $this->belongsToMany(Service::class) (to be added if needed)
    public function services()
    {
        return $this->belongsToMany(\App\Models\Service::class);
    }
}
