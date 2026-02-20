<?php

namespace App\Networks\Trustpilot\Enums;

enum TrustpilotReviewCheckStatus: string
{
    case new = 'new';
    case checking = 'checking';
    case posted = 'posted';
    case invalidUrl = 'invalid';
    case closed = 'closed';
    case unknown = 'unknown';
    case error = 'error';

    public static function uncheckable(): array
    {
        return [
            self::invalidUrl,
            self::closed,
            self::checking,
        ];
    }
}
