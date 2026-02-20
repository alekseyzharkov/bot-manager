<?php

namespace App\Traits;

use App\Models\BrowserProfile;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasBrowserProfile
{
    public function browserProfile(): BelongsTo
    {
        return $this->belongsTo(BrowserProfile::class);
    }
}
