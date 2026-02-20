<?php

namespace App\Networks\Twitch\Enums;

enum TwitchError: string
{
    case pageLoadError = 'twitch page load error';
    case rejectedAccount = 'twitch rejected account';
    case rejectedBrowser = 'twitch rejected browser';
    case rejectedIp = 'twitch rejected ip';
    case emailReceiveFailed = 'email receive failed';
    case pageNotFound = 'twitch page not found';
    case accountBanned = 'twitch account banned';
    case closedConnection = 'twitch closed connection';
    case getStartCountFailed = 'twitch get start count failed';
    case subscriptionFailed = 'twitch subscription failed';
    case streamOffline = 'twitch stream offline';
    case streamCommentTimeoutExceeded = 'twitch stream comments timeout exceeded';
    case checkOnlineFailed = 'twitch check online failed';
    case actionRequiredPhone = 'twitch action required phone';

    public function limit(): int
    {
        return match ($this) {
            self::pageNotFound,
            self::getStartCountFailed => 10,
            self::rejectedBrowser,
            self::rejectedIp,
            self::accountBanned => 0,
            self::rejectedAccount => 1,
            self::checkOnlineFailed,
            self::streamOffline => 2,
            self::emailReceiveFailed,
            self::actionRequiredPhone,
            self::closedConnection => 3,
            self::pageLoadError,
            self::streamCommentTimeoutExceeded,
            self::subscriptionFailed => 5,
        };
    }

    public function finalLimit(): int
    {
        return match ($this) {
            self::rejectedAccount => 10,
            default => 99,
        };
    }
}
