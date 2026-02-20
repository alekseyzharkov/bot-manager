<?php

namespace App\Networks\Telegram\Managers\ActionErrors;

use App\Enums\OrderCancelReason;
use App\Networks\Telegram\Enums\TelegramAccountBoostStatus;
use App\Networks\Telegram\Enums\TelegramError;
use App\Networks\Telegram\Managers\Persons\TelegramAccountBoostManager;
use App\Networks\Telegram\Models\TelegramAccountBoost;
use Illuminate\Support\Facades\DB;

class TelegramActionErrorHandler extends TelegramErrorHandler
{
    public function handleError(): void
    {
        switch ($this->telegramError) {
            case TelegramError::accountUnauthorized:
                $this->manageAccountWorkerJobs();
                break;

            case TelegramError::boostLimit:
                $this->changeBoostAccount();
                break;

            case TelegramError::chatInsteadOfChannel:
            case TelegramError::privateChannel:
            case TelegramError::noCommentInputWindow:
            case TelegramError::noFollowButton:
                $this->orderCancel($this->telegramError, OrderCancelReason::badPromotable);
                break;

            case TelegramError::boostFailed:
            case TelegramError::channelNotExists:
                $this->pauseOrderWithErrorStatus($this->telegramError, 10);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function changeBoostAccount(): void
    {
        if ($this->countWorkerJobErrors($this->telegramError->value) > $this->telegramError->limit()) {
            $boost = $this->workerJob->action->telegramAccountBoost;
            /** @var TelegramAccountBoost $newBoost */
            $newBoost = TelegramAccountBoost::query()
                ->where(function ($query) {
                    $query->where('status', TelegramAccountBoostStatus::free)->orWhere('frees_at', '<', now());
                })
                ->whereNot('telegram_account_id', $boost->telegramAccount->id)
                ->limit(1)
                ->first();

            if ($newBoost) {
                DB::transaction(function () use ($newBoost, $boost) {
                    $action = $this->workerJob->action;
                    $boostsManager = app(TelegramAccountBoostManager::class);
                    $boostsManager->book($newBoost, $action);
                    $boostsManager->free($boost);
                    $action->account()->associate($newBoost->telegramAccount);
                    $action->save();
                });
            }
        }
    }
}
