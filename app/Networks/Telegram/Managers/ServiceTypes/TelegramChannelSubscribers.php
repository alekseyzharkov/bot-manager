<?php

namespace App\Networks\Telegram\Managers\ServiceTypes;

class TelegramChannelSubscribers extends TelegramServiceTypeManager
{
    protected function shouldSubscribe(): bool
    {
        return true;
    }
}
