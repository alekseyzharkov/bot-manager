<?php

namespace App\Networks\Rutube\Enums;

enum RutubeError: string
{
    case rejectedAccount = 'rutube rejected account';
    case emailReceiveFailed = 'email receive failed';
    case accountBanned = 'rutube account banned';
    case followCheckFailed = 'rutube follow check failed';

    public function limit(): int
    {
        return match ($this) {
            self::followCheckFailed,
            self::emailReceiveFailed => 3,
            self::rejectedAccount => 1,
            self::accountBanned => 0,
        };
    }

    public function finalLimit(): int
    {
        return match ($this) {
            self::accountBanned => 0,
            self::emailReceiveFailed,
            self::rejectedAccount,
            self::followCheckFailed => 10,
        };
    }
}
