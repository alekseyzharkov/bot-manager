<?php

namespace App\Networks\Tripadvisor\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Managers\ServiceManager;
use App\Managers\WorkerJobManager;
use App\Models\Order;
use App\Models\WorkerJob;
use App\Networks\Tripadvisor\Enums\TripadvisorReviewCheckStatus;
use App\Networks\Tripadvisor\Managers\ActionErrors\TripadvisorReviewCheckActionErrorHandler;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;
use App\Networks\Tripadvisor\Models\TripadvisorAction;
use App\Networks\Tripadvisor\Models\TripadvisorReviewCheckAction;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class TripadvisorReviewCheckManager extends DefaultAccountActionTypeManager
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    protected const ERROR_HANDLE_MANAGER = TripadvisorReviewCheckActionErrorHandler::class;
    protected const ACCOUNT_CLASS = TripadvisorAccount::class;

    private const REVIEW_CHECK_INTERVAL_DAYS = 1;
    private const POSTPONE_MODERATING_REVIEWS_HOURS = 24;

    public function generateCheckWorkerJobs(Order $order): void
    {
        TripadvisorReviewCheckAction::query()
            ->where('order_id', $order->id)
            ->whereIn('check_status', [
                TripadvisorReviewCheckStatus::new,
                TripadvisorReviewCheckStatus::inModeration,
            ])
            ->whereDoesntHave('workerJob')
            ->where('checked_at', '<', now()->subDays(self::REVIEW_CHECK_INTERVAL_DAYS))
            ->each(function (TripadvisorReviewCheckAction $action) {
                $this->workerJobCreate(
                    action: $action,
                    browserProfile: app(BrowserProfileManager::class)
                        ->getFreeForAccountType('tripadvisorAccount')
                );
            });
    }

    public function createReviewCheck(TripadvisorAction $tripadvisorAction, string $url): void
    {
        TripadvisorReviewCheckAction::firstOrCreate([
            'tripadvisor_review_url' => $url,
            'tripadvisor_account_id' => $tripadvisorAction->account->id,
            'tripadvisor_action_id' => $tripadvisorAction->id,
            'order_id' => $tripadvisorAction->orders->first()->id,
        ], [
            'checked_at' => now(),
        ]);
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $reviewStatus = TripadvisorReviewCheckStatus::tryFrom(data_get($options, 'review_status'));
        if (!$reviewStatus) {
            throw new BadRequestHttpException('valid Tripadvisor review_status parameter required');
        }

        /** @var TripadvisorReviewCheckAction $tripadvisorCheckReviewAction */
        $tripadvisorCheckReviewAction = $workerJob->action;

        switch ($reviewStatus) {
            case TripadvisorReviewCheckStatus::inModeration:
                $this->wait($workerJob, self::POSTPONE_MODERATING_REVIEWS_HOURS);
                break;

            case TripadvisorReviewCheckStatus::banned:
                $this->refill($tripadvisorCheckReviewAction);
                break;

            case TripadvisorReviewCheckStatus::posted:
                $this->workerJobComplete($workerJob, $options);
                break;

            default:
                break;
        }

        $this->setStatus($tripadvisorCheckReviewAction, $reviewStatus);
    }

    private function wait(WorkerJob $workerJob, int $hours): void
    {
        app(WorkerJobManager::class)
            ->setWorkerJob($workerJob)
            ->refresh($hours * 60);
    }

    private function refill(TripadvisorReviewCheckAction $tripadvisorCheckReviewAction): void
    {
        if (
            in_array($tripadvisorCheckReviewAction->check_status->value, [
                TripadvisorReviewCheckStatus::new->value,
                TripadvisorReviewCheckStatus::inModeration->value,
            ])
        ) {
            app(WorkerJobManager::class)
                ->setWorkerJob($tripadvisorCheckReviewAction->workerJob)
                ->setFailed();

            /** @var TripadvisorAction $tripadvisorAction */
            $tripadvisorAction = $tripadvisorCheckReviewAction->tripadvisorAction;
            $order = $tripadvisorCheckReviewAction->order;
            $this->generateAnotherAction($order, $tripadvisorAction);
        }
    }

    private function generateAnotherAction(Order $order, TripadvisorAction $tripadvisorAction): void
    {
        $tripadvisorAccount = app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->setOrder($order)
            ->getAllocatableAccounts(1)
            ->first();

        if ($tripadvisorAccount) {
            $tripadvisorAction = app(TripadvisorActionManager::class)->create(
                tripadvisorAccount: $tripadvisorAccount,
                order: $order,
                review: $tripadvisorAction->comment
            );
            $this->workerJobCreate(action: $tripadvisorAction, browserProfile: $tripadvisorAccount->browserProfile);

            $this->createRefill($order);
        }
    }

    private function setStatus(
        TripadvisorReviewCheckAction $tripadvisorReviewCheckAction,
        TripadvisorReviewCheckStatus $status
    ): void {
        $tripadvisorReviewCheckAction->update([
            'check_status' => $status,
            'checked_at' => now(),
        ]);
    }
}
