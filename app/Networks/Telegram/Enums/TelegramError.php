<?php

namespace App\Networks\Telegram\Enums;

enum TelegramError: string
{
    case accountUnauthorized = 'telegram account unauthorized';
    case channelNotExists = 'telegram channel not exist';
    case authPageLoadFailed = 'telegram auth form load failed';
    case authCodeEntryFailed = 'telegram code entry failed';
    case authenticationFailed = 'telegram authentication failed';
    case authProfileDataCollectionFailed = 'telegram profile data collection failed';
    case boostFailed = 'telegram boost failed';
    case boostLimit = 'telegram boost limit';
    case noCommentInputWindow = 'telegram no comment input window';
    case privateChannel = 'telegram channel is private';
    case getStartcountFailed = 'telegram get start count failed';
    case noFollowButton = 'telegram no follow button';
    case savingBioFailed = 'telegram saving bio failed';
    case setAvatarFailed = 'telegram set avatar failed';
    case accountLostProductivity = 'telegram account lost productivity';
    case chatInsteadOfChannel = 'telegram chat instead of channel';

    public function limit(): int
    {
        return match ($this) {
            self::boostFailed,
            self::channelNotExists,
            self::noFollowButton => 10,
            self::boostLimit => 1,
            self::setAvatarFailed => 2,
            self::privateChannel,
            self::savingBioFailed,
            self::noCommentInputWindow => 3,
            self::chatInsteadOfChannel,
            self::getStartcountFailed => 5,
            default => 0,
        };
    }
}
