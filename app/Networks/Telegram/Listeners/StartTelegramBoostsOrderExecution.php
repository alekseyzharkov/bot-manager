<?php

namespace App\Networks\Telegram\Listeners;

use App\Networks\Telegram\Events\TelegramBoostActionsGenerated;
use App\Networks\Telegram\Managers\WorkerJobs\TelegramWorkerJobsManager;
use Illuminate\Contracts\Queue\ShouldQueue;

class StartTelegramBoostsOrderExecution implements ShouldQueue
{
    public $queue = 'default';

    /**
     * @throws \Throwable
     */
    public function handle(TelegramBoostActionsGenerated $event): void
    {
        app(TelegramWorkerJobsManager::class)->unpauseWorkerJobsForBoostsOrder($event->order);
    }
}
