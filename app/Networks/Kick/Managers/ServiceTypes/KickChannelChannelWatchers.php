<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

use App\Jobs\CompleteShadowJob;
use App\Models\WorkerJob;

class KickChannelChannelWatchers extends KickChannelSubscribers
{
    private const SHOULD_WATCH_STREAM_SECONDS = 900;

    public function manageShadowWorkerJob(WorkerJob $workerJob): void
    {
        CompleteShadowJob::dispatch($workerJob)
            ->delay(now()->addSeconds(self::SHOULD_WATCH_STREAM_SECONDS));
    }

    protected function shouldWatchSeconds(): ?int
    {
        return self::SHOULD_WATCH_STREAM_SECONDS;
    }
}
