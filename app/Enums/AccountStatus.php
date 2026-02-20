<?php

namespace App\Enums;

enum AccountStatus: string
{
    case new = 'new';
    case registered = 'registered';
    case registrationFailed = 'registration_failed';
    case phoneAdded = 'phone_added';
    case warmup = 'warmup';
    case active = 'active';
    case authorizing = 'authorizing';
    case required2fa = 'required_2fa';
    case unauthorized = 'unauthorized';
    case banned = 'banned';
    case duplicated = 'duplicated';
    case cooling = 'cooling';
    case frozen = 'frozen';
}
