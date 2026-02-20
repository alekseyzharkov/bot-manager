<?php

namespace App\Networks\Trustpilot\Managers\ServiceTypes;

use App\Enums\WorkerJobStatus;
use App\Managers\ScoredReviewManager;
use App\Models\AbstractAction;
use App\Models\ScoredReview;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotActionResultManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class TrustpilotReviews extends TrustpilotServiceTypeManager
{
    private const REVIEW_INTERVAL_DAYS = 30;
    private const WAIT_UNTIL_ACCOUNT_REUSE_DAYS = 21;

    public function manageOrderOptions(): void
    {
        $this->createTrustpilotReviews(data_get($this->order->options, 'reviews'));
    }

    public function completeAction(AbstractAction $action, ?array $options = null): void
    {
        $reviewUrl = data_get($options, 'review_url');
        if (!$reviewUrl) {
            throw new BadRequestHttpException('trustpilot review_url parameter required');
        }

        app(TrustpilotActionResultManager::class)->firstOrCreate($action, $reviewUrl);

        parent::completeAction($action, $options);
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
            ->whereDoesntHave(static::PROMOTABLE_ACTIONS_RELATION_NAME, function (Builder $query) {
                $query->whereHas('workerJob', function (Builder $query) {
                    $query->where('updated_at', '>', now()->subDays(self::WAIT_UNTIL_ACCOUNT_REUSE_DAYS));
                });
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    protected function comment(): ?ScoredReview
    {
        return ScoredReview::find($this->selectComment());
    }

    private function createTrustpilotReviews(array $reviews): void
    {
        $reviewDateIntervalEnd = now();
        $reviewDateIntervalStart = $reviewDateIntervalEnd->copy()->subDays(self::REVIEW_INTERVAL_DAYS);
        foreach ($reviews as $review) {
            app(ScoredReviewManager::class)->create(
                $review,
                $this->order,
                $this->randomizeTimeInsideInterval($reviewDateIntervalStart, $reviewDateIntervalEnd)
            );
        }
    }
}
