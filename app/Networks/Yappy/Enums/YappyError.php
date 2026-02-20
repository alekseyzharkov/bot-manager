<?php

namespace App\Networks\Yappy\Enums;

enum YappyError: string
{
    case authFormTimeout = 'yappy auth form timeout';
    case authFailed = 'yappy auth failed';
    case likeFailed = 'yappy like failed';
    case pageLoadFailed = 'yappy page load failed';
    case accountBanned = 'yappy account banned';
    case vkontakteInvalidPassword = 'vk invalid password';

    public function limit(): int
    {
        return match ($this) {
            self::authFormTimeout,
            self::likeFailed,
            self::pageLoadFailed => 10,
            self::authFailed,
            self::vkontakteInvalidPassword => 1,
            self::accountBanned => 0,
        };
    }
}
