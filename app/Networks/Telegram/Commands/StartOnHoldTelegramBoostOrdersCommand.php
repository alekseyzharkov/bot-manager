<?php

namespace App\Networks\Telegram\Commands;

use App\Networks\Telegram\Jobs\StartOnHoldTelegramBoostOrdersJob;
use Illuminate\Console\Command;

class StartOnHoldTelegramBoostOrdersCommand extends Command
{
    protected $signature = 'orders:start-on-hold-telegram-boosts';

    protected $description = 'Start on-hold Telegram boosts orders';

    public function handle(): void
    {
        StartOnHoldTelegramBoostOrdersJob::dispatch();
    }
}
