<?php

namespace App\Networks\Trustpilot\Managers\Checks;

use App\Enums\ProxyCategory;
use App\Enums\ServiceType;
use App\Exceptions\Handler;
use App\Managers\Abstracts\AbstractWorkerJobManager;
use App\Models\AbstractAction;
use App\Models\Order;
use App\Networks\Trustpilot\Enums\TrustpilotReviewCheckStatus;
use App\Networks\Trustpilot\Jobs\TrustpilotReviewCheckJob;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotActionManager;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotActionResultManager;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotHttpClientManager;
use App\Networks\Trustpilot\Managers\Persons\TrustpilotAccountsManager;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use App\Networks\Trustpilot\Models\TrustpilotActionResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class TrustpilotRefillChecksManager extends AbstractWorkerJobManager
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;

    public function dispatchCheckJobs(): void
    {
        $trustpilotActionResultManager = app(TrustpilotActionResultManager::class);
        $checkResultsBuilder = $trustpilotActionResultManager->checkableResultsBuilder();

        foreach ($checkResultsBuilder->cursor() as $record) {
            $trustpilotActionResult = TrustpilotActionResult::find($record->id);
            $trustpilotActionResultManager->setCheckingStatus($trustpilotActionResult);

            TrustpilotReviewCheckJob::dispatch($trustpilotActionResult)->delay(now()->addSeconds(random_int(10, 600)));
        }
    }

    public function check(TrustpilotActionResult $trustpilotActionResult): void
    {
        if (!$trustpilotActionResult->isChecking()) {
            return;
        }

        try {
            DB::beginTransaction();

            $checkResult = app(TrustpilotHttpClientManager::class)->checkReviewIsPosted($trustpilotActionResult);
            if ($checkResult === TrustpilotReviewCheckStatus::closed) {
                $this->handleClosedResult($trustpilotActionResult);
            }
            app(TrustpilotActionResultManager::class)->saveStatus($trustpilotActionResult, $checkResult);

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            app(Handler::class)->report($exception);
            app(TrustpilotActionResultManager::class)->setErrorStatus($trustpilotActionResult);
        }
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now()->addminutes(random_int(5, 100));
    }

    protected function workerJobPriority(AbstractAction $action): int
    {
        return ServiceType::trustpilotReviews->priority();
    }

    private function handleClosedResult(TrustpilotActionResult $trustpilotActionResult): void
    {
        $trustpilotAction = $trustpilotActionResult->trustpilotAction;
        $order = $trustpilotAction->orders()->first();

        $this->createRefill($order);
        $this->generateAnotherAction($order, $trustpilotAction);
    }

    private function generateAnotherAction(Order $order, TrustpilotAction $trustpilotAction): void
    {
        $trustpilotAccount = app(TrustpilotAccountsManager::class)->freeForPromotable($order->promotable);
        $trustpilotAction = app(TrustpilotActionManager::class)->create(
            trustpilotAccount: $trustpilotAccount,
            order: $order,
            review: $trustpilotAction->comment
        );

        $this->workerJobCreate(action: $trustpilotAction, browserProfile: $trustpilotAccount->browserProfile);
    }
}
