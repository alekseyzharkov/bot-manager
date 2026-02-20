<?php

namespace App\Networks\Linkedin\Enums;

enum LinkedinError: string
{
    case accountBanned = 'linkedin account banned';

    public function limit(): int
    {
        return match ($this) {
            self::accountBanned => 0,
        };
    }
}
