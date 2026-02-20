<?php

namespace App\Networks\Telegram\Managers\ActionErrors;

use App\Managers\WorkerJobManager;
use App\Managers\WorkerJobsManager;
use App\Networks\Telegram\Enums\TelegramError;
use App\Networks\Telegram\Managers\Persons\TelegramAccountManager;

class TelegramAccountAuthenticationErrorHandler extends TelegramErrorHandler
{
    private const POSTPONE_FAILED_JOB_MINUTES = 3;

    public function handleError(): void
    {
        switch ($this->telegramError) {
            case TelegramError::accountUnauthorized:
                $this->manageAccountWorkerJobs();
                break;

            case TelegramError::authProfileDataCollectionFailed:
            case TelegramError::authPageLoadFailed:
                $this->postponeJob();
                break;

            case TelegramError::authCodeEntryFailed:
            case TelegramError::authenticationFailed:
                $this->cancelJob();
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function postponeJob(): void
    {
        if ($this->countWorkerJobErrors($this->telegramError->value) > $this->telegramError->limit()) {
            app(WorkerJobManager::class)
                ->setWorkerJob($this->workerJob)
                ->refresh(self::POSTPONE_FAILED_JOB_MINUTES);
        }
    }

    protected function cancelJob(): void
    {
        if ($this->countWorkerJobErrors($this->telegramError->value) > $this->telegramError->limit()) {
            app(WorkerJobsManager::class)->cancelMany([$this->workerJob->id]);
            app(TelegramAccountManager::class)->setUnauthorized($this->workerJob->action->account);
        }
    }
}
