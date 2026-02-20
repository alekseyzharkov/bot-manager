<?php

namespace App\Networks\Telegram\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramBotReferrals;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramChannelBoosts;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramChannelBoostsDay;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramChannelBoostsMonth;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramChannelBoostsTwoWeeks;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramChannelBoostsWeek;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramChannelSubscribers;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramFirstComment;
use App\Networks\Telegram\Managers\ServiceTypes\TelegramMessageComments;

trait TelegramServiceDrivers
{
    protected function createTelegramSubscribersDriver(): ServiceTypeContract
    {
        return app(TelegramChannelSubscribers::class);
    }

    protected function createTelegramCommentsDriver(): ServiceTypeContract
    {
        return app(TelegramMessageComments::class);
    }

    protected function createTelegramBoostsDriver(): ServiceTypeContract
    {
        return app(TelegramChannelBoosts::class);
    }

    protected function createTelegramBoostsDayDriver(): ServiceTypeContract
    {
        return app(TelegramChannelBoostsDay::class);
    }

    protected function createTelegramBoostsWeekDriver(): ServiceTypeContract
    {
        return app(TelegramChannelBoostsWeek::class);
    }

    protected function createTelegramBoostsTwoWeeksDriver(): ServiceTypeContract
    {
        return app(TelegramChannelBoostsTwoWeeks::class);
    }

    protected function createTelegramBoostsMonthDriver(): ServiceTypeContract
    {
        return app(TelegramChannelBoostsMonth::class);
    }

    protected function createTelegramFirstCommentsDriver(): ServiceTypeContract
    {
        return app(TelegramFirstComment::class);
    }

    protected function createTelegramBotReferralsDriver(): ServiceTypeContract
    {
        return app(TelegramBotReferrals::class);
    }
}
