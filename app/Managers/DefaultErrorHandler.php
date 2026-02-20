<?php

namespace App\Managers;

use App\Enums\BasError;
use App\Enums\BrowserProfileStatus;
use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Jobs\SendSlackMessageJob;
use App\Jobs\SetWorkerJobFailedStatusJob;
use App\Jobs\UnstuckProxyJob;
use App\Managers\Abstracts\AbstractActionErrorHandler;
use App\Models\Proxy;
use App\Models\WorkerJobError;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use App\Reporters\WorkerJobErrorsReporter;

class DefaultErrorHandler extends AbstractActionErrorHandler
{
    private const POSTPONE_ON_INVALID_FINGERPRINTS_MINUTES = 1440;

    protected ?BasError $basError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->basError = BasError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->basError) {
            case BasError::invalidFingerprints:
                $this->jobPostpone($this->basError, self::POSTPONE_ON_INVALID_FINGERPRINTS_MINUTES);
                $this->sendFingerprintsAlert($this->basError);
                break;

            case BasError::pageLoadFailed:
                $this->changeAccount($this->basError);
                break;

            case BasError::badMailbox:
                $this->setEmailInactive($this->basError);
                $this->accountBan($this->basError);
                break;

            case BasError::scriptTimeout:
                $this->setBrowserProfileSpoiledStatus();
                break;

            case BasError::proxyFailed:
                $this->unstuckProxy(15);
                break;

            default:
                break;
        }
    }

    protected function unstuckProxy(int $minutes): void
    {
        $proxy = $this->error->proxy;
        if ($proxy && $this->countProxyErrorsQuantity($proxy, $minutes) > $this->basError->finalLimit()) {
            UnstuckProxyJob::dispatch($proxy);
        }
    }

    protected function accountBan($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            app(BaseAccountManager::class)->ban($this->workerJob->action->account);
        }
    }

    protected function googleAccountBan($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            app(GoogleAccountManager::class)->ban($this->workerJob->browserProfile->googleAccount);
        }
    }

    protected function changeAccount($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            SetWorkerJobFailedStatusJob::dispatch($this->workerJob);
        }
    }

    protected function pauseOrderWithErrorStatus($error, ?int $minutes = null): void
    {
        if ($this->countOrderErrorsQuantity($error->value, $minutes) > $error->limit()) {
            app(OrderManager::class)
                ->setOrder($this->workerJob->action->orders->first())
                ->pauseWithStatus(OrderStatus::error);
        }
    }

    protected function registrationFailed($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            app(BaseAccountManager::class)->registrationFailed($this->workerJob->action->account);
            app(WorkerJobsManager::class)->cancelMany([$this->workerJob->id]);
        }
    }

    protected function orderCancel($error, OrderCancelReason $reason): void
    {
        if ($this->countOrderErrorsQuantity($error->value) > $error->limit()) {
            app(OrderManager::class)
                ->setOrder($this->workerJob->action->orders->first())
                ->cancel($reason);
        }
    }

    protected function countAccountErrorsQuantity(string $errorMessage): int
    {
        $account = $this->workerJob->action->account;

        return app(WorkerJobErrorsReporter::class)
            ->actions($account->promotableActions())
            ->errorMessage($errorMessage)
            ->builder()
            ->count();
    }

    protected function countProxyErrorsQuantity(Proxy $proxy, int $minutes): int
    {
        $startDate = $minutes ? now()->subMinutes($minutes) : null;

        return app(WorkerJobErrorsReporter::class)
            ->errorMessages([
                BasError::proxyFailed->value,
                BasError::pageLoadFailed->value,
            ])
            ->proxyId($proxy->id)
            ->laterThen($startDate)
            ->builder()
            ->count();
    }

    protected function jobPostpone($error, int $minutes): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            app(WorkerJobManager::class)
                ->setWorkerJob($this->workerJob)
                ->refresh($minutes);
        }
    }

    protected function sendFingerprintsAlert($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            SendSlackMessageJob::dispatch(
                "No new fingerprints. Check balance and start collection ASAP."
            );
        }
    }

    protected function checkActionCancel($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            app(static::ACTION_MANAGER)->cancel($this->workerJob->action);
        }
    }

    protected function setEmailInactive($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            if ($email = $this->workerJob->action->account->email()->first()) {
                app(EmailManager::class)->setInactiveStatus($email);
            }
        }
    }

    private function setBrowserProfileSpoiledStatus(): void
    {
        $browserProfile = $this->workerJob->browserProfile;

        if ($this->countBrowserProfileErrors($this->basError->value, $browserProfile) > $this->basError->finalLimit()) {
            app(BrowserProfileManager::class)->setStatus($browserProfile, BrowserProfileStatus::spoiled);
        }
    }
}
