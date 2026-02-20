<?php

namespace App\Networks\Tripadvisor\Managers\ServiceTypes;

use App\Managers\ScoredReviewManager;
use App\Models\ScoredReview;

class TripadvisorReviews extends TripadvisorServiceTypeManager
{
    private const REVIEW_INTERVAL_DAYS = 30;

    public function manageOrderOptions(): void
    {
        $this->createTripadvisorReviews(data_get($this->order->options, 'reviews'));
    }

    protected function comment(): ?ScoredReview
    {
        return ScoredReview::find($this->selectComment());
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    private function createTripadvisorReviews(array $reviews): void
    {
        $reviewDateIntervalEnd = now();
        $reviewDateIntervalStart = $reviewDateIntervalEnd->copy()->subDays(self::REVIEW_INTERVAL_DAYS);
        foreach ($reviews as $review) {
            app(ScoredReviewManager::class)->create(
                comment: $review,
                order: $this->order,
                date: $this->randomizeTimeInsideInterval($reviewDateIntervalStart, $reviewDateIntervalEnd)
            );
        }
    }
}
