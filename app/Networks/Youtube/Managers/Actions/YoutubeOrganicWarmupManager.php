<?php

namespace App\Networks\Youtube\Managers\Actions;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Models\WorkerJob;
use App\Networks\Google\Managers\Actions\GoogleWarmupActionTypeManager;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Youtube\Models\YoutubeChannel;
use App\Networks\Youtube\Models\YoutubeOrganicWarmupAction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class YoutubeOrganicWarmupManager extends GoogleWarmupActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 50;
    private const DEFAULT_WARMUP_ACTIONS_COUNT = 7;
    private const MAX_CHANNELS_FOR_WARMUP_ACTION = 3;

    public function create(GoogleAccount $googleAccount, YoutubeChannel $youtubeChannel): void
    {
        for ($i = 1; $i <= self::DEFAULT_WARMUP_ACTIONS_COUNT; $i++) {
            $this->createWarmupAction($googleAccount, $youtubeChannel, $i);
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $this->workerJobComplete($workerJob, $options);
    }

    public function randomizeYoutubeChannels(Collection $youtubeChannels): Collection
    {
        if ($youtubeChannels->count() == 1) {
            return $youtubeChannels;
        }

        return collect($youtubeChannels->map(function (YoutubeChannel $youtubeChannel) {
            $latestOrder = $youtubeChannel->orders()->orderByDesc('created_at')->first();
            return $latestOrder ? [
                'youtube_channel' => $youtubeChannel,
                'weight' => $this->randomWeight($latestOrder->created_at),
            ] : null;
        }))
            ->filter()
            ->sortByDesc('weight')
            ->take(self::MAX_CHANNELS_FOR_WARMUP_ACTION)
            ->pluck('youtube_channel');
    }

    public function cancelWorkerJobs(array $workerJobIds): void
    {
        $accountChanged = $this->changeActionAccount($workerJobIds);

        if (!$accountChanged) {
            parent::cancelWorkerJobs($workerJobIds);
        }
    }

    private function changeActionAccount(array $workerJobIds): bool
    {
        $firstFreeAccount = $this->firstFreeAccount();

        if (!$firstFreeAccount) {
            return false;
        }

        YoutubeOrganicWarmupAction::query()
            ->whereHas('workerJob', function ($query) use ($workerJobIds) {
                return $query->whereIn('id', $workerJobIds);
            })
            ->each(function (YoutubeOrganicWarmupAction $action) use ($firstFreeAccount) {
                $this->updateActionAndWorkerJob($action, $firstFreeAccount);
            });

        return true;
    }

    private function firstFreeAccount(): ?GoogleAccount
    {
        /** @var GoogleAccount $googleAccount */
        $googleAccount = GoogleAccount::query()
            ->where('status', AccountStatus::active)
            ->whereDoesntHave('youtubeOrganicWarmUpActions', function (Builder $query) {
                $query->whereHas('workerJob', function (Builder $query) {
                    $query->whereIn('status', WorkerJobStatus::openWithFailed());
                });
            })
            ->inRandomOrder()
            ->first();

        return $googleAccount;
    }

    private function updateActionAndWorkerJob(YoutubeOrganicWarmupAction $action, GoogleAccount $googleAccount): void
    {
        $browserProfile = $googleAccount->browserProfile;
        $action->update([
            'google_account_id' => $googleAccount->id,
        ]);
        $action->workerJob()->update([
            'browser_profile_id' => $browserProfile->id,
        ]);
    }

    private function randomWeight(Carbon $orderCreatedAt): float
    {
        return random_int(1, 10000000) / (now()->diffInMinutes($orderCreatedAt) + 1);
    }

    private function createWarmupAction(
        GoogleAccount $googleAccount,
        YoutubeChannel $youtubeChannel,
        int $counter = 0
    ): void {
        $day = now()->addDays($counter);

        /** @var YoutubeOrganicWarmupAction $action */
        $action = YoutubeOrganicWarmupAction::query()
            ->whereHas('account', function (Builder $query) use ($googleAccount) {
                return $query->where('id', $googleAccount->id);
            })
            ->whereHas('workerJob', function (Builder $query) use ($day) {
                return $query->whereBetween('planned_at', [
                    $day->copy()->startOfDay(),
                    $day->copy()->endOfDay(),
                ]);
            })
            ->first();

        if ($action) {
            if (!$action->youtubeChannels->contains($youtubeChannel)) {
                $action->youtubeChannels()->attach($youtubeChannel);
            }
            return;
        }

        $action = new YoutubeOrganicWarmupAction();
        $action->account()->associate($googleAccount);
        $action = $this->setUnsubscribe($action);
        $action->save();

        $action->youtubeChannels()->attach($youtubeChannel);

        $this->workerJobCreate(action: $action, browserProfile: $googleAccount->browserProfile, counter: $counter);
    }
}
