<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

abstract class AbstractComment extends Model
{
    public function orders(): MorphToMany
    {
        return $this->morphToMany(Order::class, 'commentable');
    }
}
