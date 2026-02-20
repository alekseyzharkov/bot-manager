<?php

namespace App\Networks\Telegram\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Telegram\Managers\Promotables\TelegramChannelManager;
use App\Networks\Telegram\Managers\Promotables\TelegramMessageManager;

trait TelegramPromotableDrivers
{
    protected function createTelegramChannelDriver(): PromotableManagerContract
    {
        return app(TelegramChannelManager::class);
    }

    protected function createTelegramMessageDriver(): PromotableManagerContract
    {
        return app(TelegramMessageManager::class);
    }
}
