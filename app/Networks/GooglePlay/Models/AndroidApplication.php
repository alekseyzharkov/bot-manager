<?php

namespace App\Networks\GooglePlay\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AndroidApplication extends Promotable
{
     protected $fillable = [
        'name',
     ];

     public function applicationAccounts(): HasMany
     {
         return $this->hasMany(AndroidAccountApplication::class);
     }
}
