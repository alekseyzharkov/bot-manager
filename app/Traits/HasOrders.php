<?php

namespace App\Traits;

use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasOrders
{
    public function orders(): MorphToMany
    {
        return $this->morphToMany(Order::class, 'orderable');
    }
}
