<?php

namespace App\Networks\Coinmarketcap\Enums\Enums;

enum CoinmarketcapError: string
{
    case accountUnauthorized = 'coinmarketcap account unauthorized';
    case registrationFailed = 'coinmarketcap registration failed';
    case connectionClosed = 'coinmarketcap closed connection';
    case pageNotFound = 'coinmarketcap page not found';
    case googleAccountBanned = 'google account banned';
    case googleClosedConnection = 'google closed connection';
    case googleCheckpointPassFailed = 'google checkpoint pass failed';
    case commentFailed = 'coinmarketcap comment failed';
    case subscriptionFailed = 'coinmarketcap subscription failed';
    case noFollowButton = 'coinmarketcap no follow button';
    case noVoteBanner = 'coinmarketcap no vote banner';

    public function limit(): int
    {
        return match ($this) {
            self::subscriptionFailed,
            self::pageNotFound,
            self::commentFailed,
            self::connectionClosed,
            self::googleCheckpointPassFailed,
            self::googleClosedConnection => 3,
            self::noVoteBanner,
            self::noFollowButton => 5,
            default => 0,
        };
    }
}
