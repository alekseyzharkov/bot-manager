<?php

namespace App\Networks\Telegram\Managers\ActionErrors;

use App\Enums\ServiceType;
use App\Managers\DefaultErrorHandler;
use App\Managers\WorkerJobsManager;
use App\Models\WorkerJobError;
use App\Networks\Telegram\Enums\TelegramError;
use App\Networks\Telegram\Managers\Persons\TelegramAccountManager;

class TelegramErrorHandler extends DefaultErrorHandler
{
    protected ?TelegramError $telegramError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->telegramError = TelegramError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->telegramError) {
            case TelegramError::getStartcountFailed:
                $this->pauseOrderWithErrorStatus($this->telegramError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function manageAccountWorkerJobs()
    {
        if ($this->countWorkerJobErrors($this->telegramError->value) > $this->telegramError->limit()) {
            $account = $this->workerJob->action->account;
            app(TelegramAccountManager::class)->setUnauthorized($account);

            $serviceType = $this->workerJob->action->orders()->first()->service->type;
            switch ($serviceType) {
                case ServiceType::telegramBoosts:
                case ServiceType::telegramBoostsDay:
                case ServiceType::telegramBoostsMonth:
                case ServiceType::telegramBoostsTwoWeeks:
                case ServiceType::telegramBoostsWeek:
                    app(TelegramAccountManager::class)->freezeAccountBoosts($account);
                    break;

                default:
                    app(WorkerJobsManager::class)->cancelMany([$this->workerJob->id]);
                    break;
            }
        }
    }

    protected function manageAndroidAccountWorkerJobs()
    {
        if ($this->countWorkerJobErrors($this->telegramError->value) > $this->telegramError->limit()) {
            $account = $this->workerJob->action->account;
            app(TelegramAccountManager::class)->setAndroidUnauthorized($account);
            app(WorkerJobsManager::class)->cancelMany([$this->workerJob->id]);
        }
    }
}
