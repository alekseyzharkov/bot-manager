<?php

namespace App\Networks\GooglePlay\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AndroidAccount;
use App\Models\ScoredReview;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\GooglePlay\Managers\Actions\AndroidApplicationInstallManager;
use App\Networks\GooglePlay\Managers\Persons\AndroidAccountApplicationManager;
use App\Networks\GooglePlay\Models\GooglePlayAction;
use Carbon\Carbon;

class GoogleplayServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 3000;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;
    protected const PROMOTABLE_ACTIONS_RELATION_NAME = 'googlePlayActions';

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = GoogleAccount::class;
    private const DELAY_REVIEW_DAYS = 2;

    private AndroidAccount $androidAccount;

    public function generateActions(): void
    {
        $requiredWorkerJobsQuantity = $this->requiredWorkerJobsQuantity();
        if ($requiredWorkerJobsQuantity <= 0) {
            return;
        }

        $accounts = $this->getAllocatableAccounts($requiredWorkerJobsQuantity);

        foreach ($accounts as $account) {
            $this->createAction($account);
            $requiredWorkerJobsQuantity--;
        }

        if ($accounts->count() < $requiredWorkerJobsQuantity) {
            $applicationId = $this->order->promotable->id;
            $applicationPendingInstallsCount = app(AndroidAccountApplicationManager::class)
                ->pendingCount($applicationId);

            app(AndroidApplicationInstallManager::class)->generateForApplicationId(
                $requiredWorkerJobsQuantity - $applicationPendingInstallsCount,
                $applicationId
            );
        }
    }

    public function createAction(AbstractAccount $account): void
    {
        $action = new GooglePlayAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_comment = $this->shouldComment();
        $action->comment()->associate($this->comment());
        $action->save();
        $action->orders()->attach($this->order);

        $this->androidAccount = $account->androidAccount;

        $this->workerJobCreate(action: $action, androidAccount: $this->androidAccount);
    }

    protected function comment(): ?ScoredReview
    {
        return null;
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        /** @var Carbon $installedAt */
        $installedAt = $this->androidAccount->accountApplications()
            ->firstWhere('android_application_id', $this->order->promotable->id)
            ->installed_at;

        return $installedAt->addDays(self::DELAY_REVIEW_DAYS);
    }
}
