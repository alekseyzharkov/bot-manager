<?php

namespace App\Networks\GooglePlay\Managers\ServiceTypes;

use App\Enums\WorkerJobStatus;
use App\Managers\ScoredReviewManager;
use App\Models\ScoredReview;
use App\Networks\GooglePlay\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class GoogleplayReviews extends GoogleplayServiceTypeManager
{
    public function manageOrderOptions(): void
    {
        $this->createGooglePlayReviews(data_get($this->order->options, 'reviews'));
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->whereDoesntHave(static::PROMOTABLE_ACTIONS_RELATION_NAME, function (Builder $query) {
                $query
                    ->whereHas('orders', function (Builder $query) {
                        $query->where('service_id', $this->order->service_id);
                    })
                    ->whereMorphedTo('promotable', $this->order->promotable)
                    ->whereHas('workerJob', function (Builder $query) {
                        $query->whereIn('status', WorkerJobStatus::activeWithFailed());
                    });
            })
            ->whereHas('androidAccount.accountApplications', function (Builder $query) {
                $query->where('android_application_id', $this->order->promotable->id)
                    ->where('status', ApplicationStatus::installed);
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function comment(): ?ScoredReview
    {
        return ScoredReview::find($this->selectComment());
    }

    private function createGooglePlayReviews(array $reviews): void
    {
        foreach ($reviews as $review) {
            app(ScoredReviewManager::class)->create(
                $review,
                $this->order
            );
        }
    }
}
