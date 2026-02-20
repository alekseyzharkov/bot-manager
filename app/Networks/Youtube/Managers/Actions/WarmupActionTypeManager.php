<?php

namespace App\Networks\Youtube\Managers\Actions;

use App\Http\Controllers\WorkerJobsController;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use Carbon\Carbon;

class WarmupActionTypeManager extends DefaultAccountActionTypeManager
{
    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        $day = now()->addDays($counter ?? 0);

        return $day->setTimeFromTimeString(WorkerJobsController::UTC_TIME_TO_START_JOBS)->addSeconds(
            $this->randomTime($day)
        );
    }

    private function randomTime(Carbon $day): int
    {
        $now = now();
        $dayStart = $day->copy()->setTimeFromTimeString(WorkerJobsController::UTC_TIME_TO_START_JOBS);
        if ($dayStart->isBefore($now)) {
            $dayStart = $now;
        }
        $dayEnd = $day->copy()->setTimeFromTimeString(WorkerJobsController::UTC_TIME_TO_STOP_JOBS);

        return random_int(0, $dayStart->diffInSeconds($dayEnd));
    }
}
