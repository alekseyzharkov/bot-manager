<?php

namespace App\Networks\Google\Enums;

enum GoogleError: string
{
    case accountBanned = 'google account banned';
    case authFailed = 'google authorization failed';
    case youtubeAccountTerminated = 'youtube account terminated';
    case youtubePageLoadFailed = 'youtube page load failed';
    case youtubeSubscriptionFailed = 'youtube subscription failed';
    case captchaFailed = 'captcha resolve failed';
    case required2fa = 'google required 2FA';
    case youtubeCommentingTurnedOff = 'youtube сommenting turned off';
    case youtubeVideoUnavailable = 'youtube video unavailable';
    case youtubeVideoCommentingPaused = 'youtube video commenting paused';
    case youtubeCommentFailed = 'youtube comment failed';
    case youtubeVideoSearchFailed = 'youtube video search failed';

    public function limit(): int
    {
        return match ($this) {
            self::youtubeCommentingTurnedOff,
            self::youtubeCommentFailed,
            self::youtubeSubscriptionFailed,
            self::youtubeAccountTerminated,
            self::captchaFailed,
            self::youtubeVideoUnavailable,
            self::authFailed => 5,
            self::youtubeVideoSearchFailed => 3,
            self::youtubePageLoadFailed => 2,
            self::youtubeVideoCommentingPaused => 1,
            self::required2fa,
            self::accountBanned => 0,
        };
    }
}
