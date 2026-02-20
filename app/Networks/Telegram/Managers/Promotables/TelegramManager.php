<?php

namespace App\Networks\Telegram\Managers\Promotables;

use App\Networks\Telegram\Models\TelegramChannel;
use App\Networks\Telegram\Models\TelegramMessage;
use Clickadilla\LaravelSocialProvider\UrlParsers\Telegram\TelegramChannelParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Telegram\TelegramMessageParser;

class TelegramManager
{
    protected string $telegramChannelId;
    protected string $telegramMessageId;

    public function __construct(
        protected readonly TelegramChannelParser $telegramChannelParser,
        protected readonly TelegramMessageParser $telegramMessageParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->telegramChannelId = $this->telegramChannelParser->parseUrl($url);
        $this->telegramMessageId = $this->telegramMessageParser->parseUrl($url);

        return $this;
    }

    protected function telegramChannel(): TelegramChannel
    {
        $telegramChannel = TelegramChannel::where(['telegram_channel_id' => $this->telegramChannelId])->first();
        if ($telegramChannel) {
            return $telegramChannel;
        }

        $telegramChannel = new TelegramChannel();
        $telegramChannel->telegram_channel_id = $this->telegramChannelId;
        $telegramChannel->save();

        return $telegramChannel;
    }

    protected function telegramMessage(): TelegramMessage
    {
        $telegramMessage = TelegramMessage::where(['telegram_message_id' => $this->telegramMessageId])->first();
        if ($telegramMessage) {
            return $telegramMessage;
        }

        $telegramMessage = new TelegramMessage();
        $telegramMessage->telegram_message_id = $this->telegramMessageId;
        $telegramMessage->telegramChannel()->associate($this->telegramChannel());
        $telegramMessage->save();

        return $telegramMessage;
    }
}
