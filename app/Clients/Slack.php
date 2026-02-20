<?php

namespace App\Clients;

use Illuminate\Support\Facades\Http;

class Slack
{
    private const BOT_MANAGER_CHANNEL_WEBHOOK_URL
        = '[removed for security reasons]';

    public function send(string $message): string
    {
        $result = Http::withBody(
            '{"text":"' . $message . '"}',
            'application/json'
        )->post(self::BOT_MANAGER_CHANNEL_WEBHOOK_URL);

        return $result->body();
    }
}
