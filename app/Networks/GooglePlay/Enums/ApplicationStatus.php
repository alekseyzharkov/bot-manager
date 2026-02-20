<?php

namespace App\Networks\GooglePlay\Enums;

enum ApplicationStatus: string
{
    case pending = 'pending';
    case installed = 'installed';
}
