<?php

namespace App\Enums;

use App\Traits\HasArrays;

enum OrderCancelReason: string
{
    use HasArrays;

    case vastService = 'vast_service';
    case admin = 'admin';
    case wrongData = 'wrong_data';
    case badPromotable = 'bad_promotable';
    case promotableLimits = 'promotable_limits';
}
