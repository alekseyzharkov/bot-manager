<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\MorphTo;

trait HasPromotable
{
    public function promotable(): MorphTo
    {
        return $this->morphTo();
    }
}
