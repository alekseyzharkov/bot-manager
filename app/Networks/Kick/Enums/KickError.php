<?php

namespace App\Networks\Kick\Enums;

enum KickError: string
{
    case lockedByCloudflare = 'kick locked by cloudflare security';
    case subscriptionFailed = 'kick subscription failed';
    case streamCommentTimeoutExceeded = 'kick stream comments timeout exceeded';
    case pageNotFound = 'kick page not found';
    case streamOffline = 'kick stream offline';
    case rejectedAccount = 'kick rejected account';
    case rejectedBrowser = 'kick rejected browser';
    case rejectedEmail = 'kick rejected email';
    case getStartCountFailed = 'kick get start count failed';
    case actionFailed = 'kick action failed';
    case accountBanned = 'kick account banned';
    case notFoundButton = 'kick subscribe button not found';
    case siteBusy = 'kick site busy';
    case emojisOnly = 'kick stream comments emoticon only';
    case checkOnlineFailed = 'kick check online failed';
    case streamCheckCloudflareBlocked = 'kick stream check cloudflare blocked';
    case emailReceiveFailed = 'email receive failed';
    case channelIdEmpty = 'kick channel id empty';

    public function limit(): int
    {
        return match ($this) {
            self::rejectedEmail,
            self::streamCheckCloudflareBlocked,
            self::channelIdEmpty,
            self::accountBanned => 0,
            self::checkOnlineFailed,
            self::streamOffline => 2,
            self::emailReceiveFailed,
            self::rejectedAccount,
            self::pageNotFound,
            self::siteBusy => 3,
            self::lockedByCloudflare,
            self::emojisOnly,
            self::notFoundButton => 5,
            self::subscriptionFailed => 21,
            self::streamCommentTimeoutExceeded => 22,
            self::actionFailed => 100,
            default => 10,
        };
    }

    public function finalLimit(): int
    {
        return match ($this) {
            self::pageNotFound => 99,
            self::rejectedAccount => 7,
            default => self::limit(),
        };
    }
}
