<?php

namespace App\Networks\Tripadvisor\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Models\AbstractAccount;
use App\Models\Order;
use App\Models\ScoredReview;
use App\Models\WorkerJob;
use App\Networks\Tripadvisor\Managers\ActionErrors\TripadvisorActionErrorHandler;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;
use App\Networks\Tripadvisor\Models\TripadvisorAction;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class TripadvisorActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 50;
    protected const ERROR_HANDLE_MANAGER = TripadvisorActionErrorHandler::class;

    public function create(
        AbstractAccount|TripadvisorAccount $tripadvisorAccount,
        Order $order,
        ScoredReview $review
    ): TripadvisorAction {
        $tripadvisorAction = new TripadvisorAction();
        $tripadvisorAction->account()->associate($tripadvisorAccount);
        $tripadvisorAction->promotable()->associate($order->promotable);
        $tripadvisorAction->should_comment = true;
        $tripadvisorAction->comment()->associate($review);
        $tripadvisorAction->save();
        $tripadvisorAction->orders()->attach($order);

        return $tripadvisorAction;
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $reviewUrl = data_get($options, 'review_url');
        if (!$reviewUrl) {
            throw new BadRequestHttpException('tripadvisor review_url parameter required');
        }

        parent::complete($workerJob, $options);

        app(TripadvisorReviewCheckManager::class)->createReviewCheck($workerJob->action, $reviewUrl);
    }
}
