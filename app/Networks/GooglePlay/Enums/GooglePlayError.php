<?php

namespace App\Networks\GooglePlay\Enums;

enum GooglePlayError: string
{
    case googleAccountBanned = 'google account banned';
    case authFailed = 'google authorization failed';
    case captchaFailed = 'captcha resolve failed';
    case required2fa = 'google required 2FA';

    public function limit(): int
    {
        return match ($this) {
            self::captchaFailed,
            self::authFailed,
            self::required2fa,
            self::googleAccountBanned => 0,
        };
    }
}
