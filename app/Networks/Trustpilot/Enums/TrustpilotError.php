<?php

namespace App\Networks\Trustpilot\Enums;

enum TrustpilotError: string
{
    case accountBanned = 'trustpilot account banned';
    case websiteClosed = 'trustpilot company website closed';
    case reviewPageNotFound = 'trustpilot review page not found';
    case reviewUrlResolveFailed = 'trustpilot review url resolve failed';
    case accountRejected = 'trustpilot rejected account';
    case formLoadFailed = 'trustpilot form load failed';
    case pageLoadError = 'trustpilot page load error';
    case emailReceiveFailed = 'email receive failed';

    public function limit(): int
    {
        return match ($this) {
            self::pageLoadError,
            self::formLoadFailed => 5,
            self::accountBanned => 0,
            default => 3,
        };
    }

    public function finalLimit(): int
    {
        return match ($this) {
            self::pageLoadError,
            self::formLoadFailed => 20,
            default => self::limit(),
        };
    }
}
