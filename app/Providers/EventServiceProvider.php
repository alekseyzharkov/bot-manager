<?php

namespace App\Providers;

use App\Events\AccountBanned;
use App\Events\AccountFrozen;
use App\Events\AndroidAccountInitialised;
use App\Events\WorkerJobsCanceled;
use App\Listeners\DeleteWorkerJobsWithDependencies;
use App\Listeners\RemoveAccountFromOrderActions;
use App\Networks\Coingecko\Listeners\BanCoingeckoAccount;
use App\Networks\Coingecko\Listeners\CreateCoingeckoAccount;
use App\Networks\Coinmarketcap\Listeners\BanCoinmarketcapAccount;
use App\Networks\Coinmarketcap\Listeners\CreateCoinmarketcapAccount;
use App\Networks\Google\Events\GoogleAccountActivated;
use App\Networks\Google\Events\GoogleAccountBanned;
use App\Networks\Google\Events\GoogleAccountPrewarmuped;
use App\Networks\Google\Listeners\GenerateGoogleAccountRegistrationAction;
use App\Networks\Google\Listeners\LinkGoogleAccountToAndroidAccount;
use App\Networks\Telegram\Events\TelegramBoostActionsGenerated;
use App\Networks\Telegram\Listeners\StartTelegramBoostsOrderExecution;
use App\Networks\Twitter\Listeners\BanTwitterAccount;
use App\Networks\Twitter\Listeners\CreateTwitterAccount;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        AccountBanned::class => [
            RemoveAccountFromOrderActions::class,
        ],
        AccountFrozen::class => [
            RemoveAccountFromOrderActions::class,
        ],
        GoogleAccountBanned::class => [
            BanCoinmarketcapAccount::class,
            BanCoingeckoAccount::class,
            BanTwitterAccount::class,
        ],
        GoogleAccountPrewarmuped::class => [
            GenerateGoogleAccountRegistrationAction::class,
        ],
        TelegramBoostActionsGenerated::class => [
            StartTelegramBoostsOrderExecution::class,
        ],
        WorkerJobsCanceled::class => [
            DeleteWorkerJobsWithDependencies::class,
        ],
        GoogleAccountActivated::class => [
            CreateTwitterAccount::class,
            CreateCoinmarketcapAccount::class,
            CreateCoingeckoAccount::class,
        ],
        AndroidAccountInitialised::class => [
            LinkGoogleAccountToAndroidAccount::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
