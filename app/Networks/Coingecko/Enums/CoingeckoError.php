<?php

namespace App\Networks\Coingecko\Enums;

enum CoingeckoError: string
{
    case accountUnauthorized = 'coingecko account unauthorized';
    case registrationFailed = 'coingecko registration failed';
    case connectionClosed = 'coingecko closed connection';
    case googleAccountBanned = 'google account banned';
    case googleClosedConnection = 'google closed connection';
    case googleCheckpointPassFailed = 'google checkpoint pass failed';
    case googleAuthPageLoadFailed = 'google auth page load failed';

    public function limit(): int
    {
        return match ($this) {
            self::connectionClosed,
            self::googleCheckpointPassFailed,
            self::googleAuthPageLoadFailed,
            self::googleClosedConnection => 3,
            default => 0,
        };
    }
}
