<?php

namespace App\Networks\Telegram\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Telegram\Managers\Actions\TelegramActionManager;
use App\Networks\Telegram\Managers\Actions\TelegramAndroidAuthenticationManager;
use App\Networks\Telegram\Managers\Actions\TelegramAuthenticationCodeActionManager;
use App\Networks\Telegram\Managers\Actions\TelegramBotReferralsActionManager;
use App\Networks\Telegram\Managers\Actions\TelegramFirstCommentActionManager;
use App\Networks\Telegram\Managers\Actions\TelegramWebAuthenticationManager;

trait TelegramActionDrivers
{
    protected function createTelegramAccountAuthenticationDriver(): ActionTypeContract
    {
        return app(TelegramWebAuthenticationManager::class);
    }

    protected function createTelegramAndroidAuthenticationDriver(): ActionTypeContract
    {
        return app(TelegramAndroidAuthenticationManager::class);
    }

    protected function createTelegramDriver(): ActionTypeContract
    {
        return app(TelegramActionManager::class);
    }

    protected function createTelegramFirstCommentDriver(): ActionTypeContract
    {
        return app(TelegramFirstCommentActionManager::class);
    }

    protected function createTelegramBotReferDriver(): ActionTypeContract
    {
        return app(TelegramBotReferralsActionManager::class);
    }

    protected function createTelegramAuthenticationCodeDriver(): ActionTypeContract
    {
        return app(TelegramAuthenticationCodeActionManager::class);
    }
}
