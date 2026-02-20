<?php

namespace App\Enums;

enum WaitResponse: string
{
    case busyProxy = 'proxy is busy';
    case frozenProxy = 'proxy is frozen';
    case proxyNotFound = 'no proxy with requested id';
    case noJobs = 'no appropriate jobs';
    case serverException = 'server exception';
    case noFreeProxy = 'no free proxy';

    public function waitMinutes(): int
    {
        return match ($this) {
            self::noJobs,
            self::noFreeProxy => 15,
            self::busyProxy => 30,
            self::frozenProxy => 45,
            self::serverException => 90,
            self::proxyNotFound => 50,
        };
    }
}
