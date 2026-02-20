<?php

namespace App\Networks\Kick\Commands;

use App\Managers\OrdersManager;
use Illuminate\Console\Command;

class PurgeOldKickCommentOrdersCommand extends Command
{
    protected $signature = 'orders:complete-old-comments
                        {daysLimit : days old}';

    protected $description = 'Purge orders comments older then selected days';

    public function handle(): void
    {
        app(OrdersManager::class)->completeOldCommentOrders(
            $this->argument('daysLimit')
        );
    }
}
