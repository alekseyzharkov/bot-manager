<?php

namespace App\Listeners;

use App\Events\AccountBanned;
use App\Events\AccountFrozen;
use App\Managers\WorkerJobsManager;
use Illuminate\Contracts\Queue\ShouldQueue;

class RemoveAccountFromOrderActions implements ShouldQueue
{
    public $queue = 'remover';

    public function handle(AccountBanned|AccountFrozen $event): void
    {
        app(WorkerJobsManager::class)->removeWorkerJobsForAccount($event->account);
    }
}
