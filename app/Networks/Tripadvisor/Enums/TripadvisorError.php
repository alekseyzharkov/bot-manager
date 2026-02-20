<?php

namespace App\Networks\Tripadvisor\Enums;

enum TripadvisorError: string
{
    case authFailed = 'tripadvisor authorisation failed';
    case registrationFailed = 'tripadvisor registration failed';
    case accountBanned = 'tripadvisor account banned';

    public function limit(): int
    {
        return match ($this) {
            self::authFailed,
            self::accountBanned,
            self::registrationFailed => 0,
        };
    }
}
