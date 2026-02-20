<?php

namespace App\Networks\Telegram\Managers\Persons;

use App\Networks\Telegram\Enums\TelegramAccountBoostStatus;
use App\Networks\Telegram\Models\TelegramAccountBoost;
use App\Networks\Telegram\Models\TelegramAction;
use Carbon\Carbon;

class TelegramAccountBoostManager
{
    public function deploy(TelegramAccountBoost $boost, Carbon $startDate, Carbon $endDate): void
    {
        $boost->status = TelegramAccountBoostStatus::deployed;
        $boost->deployed_at = $startDate;
        $boost->frees_at = $endDate;

        $boost->save();
    }

    public function book(TelegramAccountBoost $boost, TelegramAction $telegramAction): void
    {
        $boost->status = TelegramAccountBoostStatus::booked;
        $boost->deployed_at = null;
        $boost->frees_at = null;

        $boost->telegramActions()->save($telegramAction);
        $boost->save();
    }

    public function free(TelegramAccountBoost $boost): void
    {
        $boost->status = TelegramAccountBoostStatus::free;
        $boost->deployed_at = null;
        $boost->frees_at = null;

        $boost->save();
    }

    public function refreshStatus(TelegramAccountBoost $boost): void
    {
        if ($boost->frees_at > now()) {
            $boost->status = TelegramAccountBoostStatus::deployed;
        } else {
            $boost->status = TelegramAccountBoostStatus::free;
            $boost->deployed_at = null;
            $boost->frees_at = null;
        }

        $boost->save();
    }
}
