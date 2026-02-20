<?php

namespace App\Traits;

use App\Models\PhoneNumber;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasPhones
{
    public function phoneNumbers(): MorphToMany
    {
        return $this->morphToMany(PhoneNumber::class, 'phonable');
    }
}
