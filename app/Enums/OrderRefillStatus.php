<?php

namespace App\Enums;

enum OrderRefillStatus: string
{
    case inProgress = 'in_progress';
    case completed = 'completed';
    case canceled = 'canceled';
}
