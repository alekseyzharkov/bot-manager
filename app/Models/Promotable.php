<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

abstract class Promotable extends Model
{
    public function orders(): MorphMany
    {
        return $this->morphMany(Order::class, 'promotable');
    }
}
