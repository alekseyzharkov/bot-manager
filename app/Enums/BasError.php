<?php

namespace App\Enums;

enum BasError: string
{
    case unknownError = 'unknown error';
    case proxyFailed = 'proxy failed';
    case profileReadError = 'profile read error';
    case invalidFingerprints = 'invalid fingerprints';
    case pageLoadFailed = 'page load failed';
    case badMailbox = 'bad mailbox';
    case scriptTimeout = 'script timeout';

    public function limit(): int
    {
        return match ($this) {
            self::unknownError,
            self::proxyFailed => 10,
            self::invalidFingerprints => 1,
            self::pageLoadFailed => 5,
            self::scriptTimeout => 7,
            self::badMailbox,
            self::profileReadError => 0,
        };
    }

    public function finalLimit(): int
    {
        return match ($this) {
            self::proxyFailed => 15,
            self::scriptTimeout => 20,
            default => self::limit(),
        };
    }
}
