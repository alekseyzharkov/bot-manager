<?php

namespace App\Networks\Tripadvisor\Models;

use App\Models\Promotable;

class TripadvisorUrl extends Promotable
{
    public $fillable = [
        'url',
    ];
}
