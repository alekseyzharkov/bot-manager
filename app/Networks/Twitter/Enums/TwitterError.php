<?php

namespace App\Networks\Twitter\Enums;

enum TwitterError: string
{
    // handled
    case authorizationFailed = 'twitter authorization failed';
    case authorizationFormError = 'twitter authorization form error';
    case usernameMissing = 'twitter authentication username missing';
    case accountBanned = 'twitter account banned';
    case phoneRequired = 'twitter required phone';
    case pageNotFound = 'twitter page not found';
    case pageLoadFailed = 'twitter page load failed';
    case noFollowButton = 'twitter no follow button';
    case dailyLimit = 'twitter account daily limit';
    case getStartcountFailed = 'twitter get start count failed';
    case googleAccountBanned = 'google account banned';
    case closedConnection = 'twitter closed connection';
    case noCommentBox = 'twitter no comment box';
    case noSendCommentsButton = 'twitter no send comment button';
    case postAccountSuspended = 'twitter post account suspended';
    case followCheckFailed = 'twitter follow check failed';
    case gmailReceiveFailed = 'gmail email receive failed';
    case emailReceiveFailed = 'email receive failed';
    case postOtdated = 'twitter post link outdated';
    case noRepostButton = 'twitter no repost button';
    case delayedSubscription = 'twitter delayed subscription';
    case rejectedBrowser = 'twitter rejected browser';
    case gmailFailed = 'gmail page load failed';
    case spaceListeningStoped = 'twitter space listening stream stopped';
    case spaceListeningNotStarted = 'twitter space listening stream not started';
    case captchaFailed = 'captcha resolve failed';
    case accountRegistrationError = 'twitter account registration error';

    public function limit(): int
    {
        return match ($this) {
            self::closedConnection,
            self::noSendCommentsButton,
            self::authorizationFailed,
            self::spaceListeningNotStarted,
            self::noCommentBox=> 1,
            self::pageNotFound,
            self::pageLoadFailed,
            self::getStartcountFailed,
            self::gmailReceiveFailed,
            self::emailReceiveFailed,
            self::postOtdated,
            self::noRepostButton,
            self::delayedSubscription,
            self::noFollowButton => 2,
            self::captchaFailed => 3,
            self::spaceListeningStoped => 5,
            self::gmailFailed,
            self::followCheckFailed => 10,
            default => 0,
        };
    }
}
