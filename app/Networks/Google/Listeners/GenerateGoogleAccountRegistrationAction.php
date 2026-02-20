<?php

namespace App\Networks\Google\Listeners;

use App\Enums\WorkerJobStatus;
use App\Networks\Google\Events\GoogleAccountPrewarmuped;
use App\Networks\Google\Managers\Actions\GoogleAccountRegistrationManager;
use App\Networks\Google\Models\GoogleAccountPrewarmupAction;
use App\Networks\Google\Models\GoogleAccountRegistrationAction;
use App\Reporters\WorkerJobsReporter;
use Illuminate\Contracts\Queue\ShouldQueue;

class GenerateGoogleAccountRegistrationAction implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountPrewarmuped $event): void
    {
        $googleAccount = $event->googleAccount;

        $uncompletedPreWarmupsCount = app(WorkerJobsReporter::class)
            ->actionTypes([GoogleAccountPrewarmupAction::class])
            ->actionAccount($googleAccount)
            ->statuses(WorkerJobStatus::open())
            ->builder()
            ->count();

        if ($uncompletedPreWarmupsCount === 0) {
            app(GoogleAccountRegistrationManager::class)
                ->createAccountAction($googleAccount, new GoogleAccountRegistrationAction());
        }
    }
}
