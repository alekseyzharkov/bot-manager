<?php

namespace App\Networks\Telegram\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Telegram\Models\TelegramMessage;

class TelegramMessageManager extends TelegramManager implements PromotableManagerContract
{
    public function getPromotable(string $url): TelegramMessage
    {
        return $this->setUrl($url)->telegramMessage();
    }
}
