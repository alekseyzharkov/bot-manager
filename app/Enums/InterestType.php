<?php

namespace App\Enums;

use App\Traits\HasArrays;

enum InterestType: string
{
    use HasArrays;

    case i1 = '1';
    case i2 = '2';
    case i3 = '3';
    case i4 = '4';
    case i5 = '5';
    case i6 = '6';
    case i7 = '7';
}
