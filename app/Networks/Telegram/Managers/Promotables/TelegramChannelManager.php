<?php

namespace App\Networks\Telegram\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Telegram\Models\TelegramChannel;

class TelegramChannelManager extends TelegramManager implements PromotableManagerContract
{
    public function getPromotable(string $url): TelegramChannel
    {
        return $this->setUrl($url)->telegramChannel();
    }
}
