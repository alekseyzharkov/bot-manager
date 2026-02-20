<?php

namespace App\Enums;

use App\Traits\HasArrays;

enum ProxyCategory: string
{
    use HasArrays;

    case mobileRussian = 'mob_russian';
    case mobileForeign = 'mob_foreign';
    case staticRussian = 'static_russian';
    case staticForeign = 'static_foreign';
}
