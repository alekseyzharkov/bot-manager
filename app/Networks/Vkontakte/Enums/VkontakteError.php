<?php

namespace App\Networks\Vkontakte\Enums;

enum VkontakteError: string
{
    case accountUnauthorized = 'vk account unauthorized';
    case invalidPassword = 'vk invalid password';
    case pageLoadFailed  = 'vk page load failed';
    case invalidLogin = 'vk invalid login';
    case authTimeout = 'vk auth timeout';
    case accountBanned = 'vk account banned';
    case authCheckFailed = 'vk authorization check failed';
    case captchaResolveFailed = 'captcha resolve failed';
    case rejectedBrowser = 'vk rejected browser';

    public function limit(): int
    {
        return match ($this) {
            self::pageLoadFailed,
            self::invalidPassword => 3,
            default => 0,
        };
    }
}
