<?php

namespace App\Jobs;

use App\Clients\Slack;
use App\Exceptions\Handler;
use Throwable;

class SendSlackMessageJob extends Job
{
    public function __construct(private readonly string $message)
    {
    }

    public function handle(): void
    {
        try {
            app(Slack::class)->send($this->message);
        } catch (Throwable $exception) {
            app(Handler::class)->report($exception);
        }
    }
}
