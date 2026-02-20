<?php

namespace App\Networks\Kick\Managers\Actions;

use App\Enums\OrderStatus;
use App\Enums\ServiceType;
use App\Managers\Actions\ChannelStreamCheckManager;
use App\Models\Promotable;
use App\Networks\Kick\Managers\ActionErrors\KickChannelStreamCheckErrorHandler;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickChannelStreamCheckAction;
use App\Reporters\OrdersReporter;
use Illuminate\Database\Eloquent\Collection;

class KickChannelStreamCheckManager extends ChannelStreamCheckManager
{
    protected const ERROR_HANDLE_MANAGER = KickChannelStreamCheckErrorHandler::class;
    protected const ACTION_CLASS = KickChannelStreamCheckAction::class;
    protected const ACCOUNT_CLASS = KickAccount::class;
    protected const ACTION_DELAY_MINUTES = 25;

    protected function pausedStreamOrdersWithPromotable(Promotable $kickChannel): Collection
    {
        return app(OrdersReporter::class)
            ->statuses([
                OrderStatus::onHold,
            ])
            ->withPromotable($kickChannel)
            ->serviceTypes([
                ServiceType::kickComments,
                ServiceType::kickPositiveComments,
                ServiceType::kickNegativeComments,
                ServiceType::kickWatchers,
            ])
            ->builder()
            ->get();
    }
}
