<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\MorphTo;

trait HasComment
{
    public function comment(): MorphTo
    {
        return $this->morphTo();
    }
}
