<?php

namespace App\Managers;

use Illuminate\Support\Facades\Redis;

class RedisMutex
{
    public function __construct(
        private readonly int $releaseAfterInSeconds,
        private readonly int $blockTimeInSeconds,
    ) {
    }

    public function synchronized(string $name, callable $callable): mixed
    {
        return Redis::funnel($name)
            ->limit(1)
            ->releaseAfter($this->releaseAfterInSeconds)
            ->block($this->blockTimeInSeconds)
            ->then($callable);
    }
}
