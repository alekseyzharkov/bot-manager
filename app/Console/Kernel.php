<?php

namespace App\Console;

use App\Console\Commands\CheckMobileProxyBalanceCommand;
use App\Console\Commands\CreateAndroidAccountsCommand;
use App\Console\Commands\GenerateActionsForProcessingOrdersCommand;
use App\Console\Commands\GenerateChannelFollowersCheckActionsCommand;
use App\Console\Commands\PurgeStuckWorkerJobsCommand;
use App\Console\Commands\RefreshMobileProxiesExternalDataCommand;
use App\Console\Commands\StartPendingOrdersCommand;
use App\Models\Setting;
use App\Networks\Coingecko\Commands\CreateCoingeckoAccountsCommand;
use App\Networks\Coingecko\Commands\CreateCoingeckoAccountWarmupWorkerJobsCommand;
use App\Networks\Coinmarketcap\Commands\CreateCoinmarketcapAccountsCommand;
use App\Networks\Coinmarketcap\Commands\CreateCoinmarketcapAccountWarmupWorkerJobsCommand;
use App\Networks\Google\Commands\CreateGoogleAccountsCommand;
use App\Networks\Google\Commands\CreateGoogleAccountWarmupWorkerJobsCommand;
use App\Networks\Google\Commands\InsertGoogleAccountsCommand;
use App\Networks\GooglePlay\Commands\CreateAndroidApplicationInstallationActionsCommand;
use App\Networks\Kick\Commands\CreateKickAccountsCommand;
use App\Networks\Kick\Commands\PurgeOldKickCommentOrdersCommand;
use App\Networks\Linkedin\Commands\CreateLinkedinAccountsCommand;
use App\Networks\Rutube\Commands\CreateRutubeAccountsCommand;
use App\Networks\Telegram\Commands\StartOnHoldTelegramBoostOrdersCommand;
use App\Networks\Tripadvisor\Commands\CreateTripadvisorAccountsCommand;
use App\Networks\Tripadvisor\Commands\TripadvisorStartRefillChecksCommand;
use App\Networks\Trustpilot\Commands\CreateTrustpilotAccountsCommand;
use App\Networks\Trustpilot\Commands\TrustpilorStartRefillChecksCommand;
use App\Networks\Twitch\Commands\CreateTwitchAccountsCommand;
use App\Networks\Twitter\Commands\CreateTwitterAccountsCommand;
use App\Networks\Twitter\Commands\CreateTwitterAccountWarmupWorkerJobsCommand;
use App\Networks\Twitter\Commands\InsertTwitterAccountsCommand;
use App\Networks\Vkontakte\Commands\GenerateVKontakteAccountsAuthorizationActionsCommand;
use App\Networks\Vkontakte\Commands\InsertVkontakteAccountsCommand;
use App\Networks\Yappy\Commands\CreateYappyAccountsCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        CreateKickAccountsCommand::class,
        PurgeOldKickCommentOrdersCommand::class,
        CreateLinkedinAccountsCommand::class,
        StartOnHoldTelegramBoostOrdersCommand::class,
        CreateTrustpilotAccountsCommand::class,
        CreateTwitchAccountsCommand::class,
        CreateTwitterAccountsCommand::class,
        CreateTwitterAccountWarmupWorkerJobsCommand::class,
        InsertTwitterAccountsCommand::class,
        CreateYappyAccountsCommand::class,
        CreateGoogleAccountsCommand::class,
        CreateGoogleAccountWarmupWorkerJobsCommand::class,
        InsertGoogleAccountsCommand::class,
        InsertVkontakteAccountsCommand::class,
        GenerateVKontakteAccountsAuthorizationActionsCommand::class,
        CreateCoinmarketcapAccountsCommand::class,
        CreateCoinmarketcapAccountWarmupWorkerJobsCommand::class,
        TrustpilorStartRefillChecksCommand::class,
        CreateAndroidAccountsCommand::class,
        CreateAndroidApplicationInstallationActionsCommand::class,
        CreateCoingeckoAccountsCommand::class,
        CreateCoingeckoAccountWarmupWorkerJobsCommand::class,
        CreateRutubeAccountsCommand::class,
        CreateTripadvisorAccountsCommand::class,
        TripadvisorStartRefillChecksCommand::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // create new accounts
        $schedule->command(CreateGoogleAccountsCommand::class, [
            Setting::get('DAILY_CREATE_GOOGLE_ACCOUNTS_QUANTITY'),
        ])->dailyAt('2:30');
        $schedule->command(CreateTwitchAccountsCommand::class, [
            Setting::get('DAILY_CREATE_TWITCH_ACCOUNTS_QUANTITY'),
        ])->dailyAt('3:00');
        $schedule->command(CreateKickAccountsCommand::class, [
            Setting::get('DAILY_CREATE_KICK_ACCOUNTS_QUANTITY'),
        ])->dailyAt('3:30');
        $schedule->command(CreateRutubeAccountsCommand::class, [
            Setting::get('DAILY_CREATE_RUTUBE_ACCOUNTS_QUANTITY'),
        ])->dailyAt('4:00');
        $schedule->command(CreateTripadvisorAccountsCommand::class, [
            Setting::get('DAILY_CREATE_TRIPADVISOR_ACCOUNTS_QUANTITY'),
        ])->dailyAt('4:30');

        $schedule->command(CreateGoogleAccountWarmupWorkerJobsCommand::class, [
            Setting::get('DAILY_CREATE_GOOGLE_WARMUPS_QUANTITY'),
        ])->dailyAt('6:00');
        $schedule->command(CreateTwitterAccountWarmupWorkerJobsCommand::class, [
            Setting::get('DAILY_CREATE_TWITTER_WARMUPS_QUANTITY'),
        ])->dailyAt('5:00');
        $schedule->command(CreateCoinmarketcapAccountWarmupWorkerJobsCommand::class, [
            Setting::get('DAILY_CREATE_COINMARKETCAP_WARMUPS_QUANTITY'),
        ])->dailyAt('7:00');
        $schedule->command(CreateCoingeckoAccountWarmupWorkerJobsCommand::class, [
            Setting::get('DAILY_CREATE_COINGECKO_WARMUPS_QUANTITY'),
        ])->dailyAt('7:00');

        // start pending orders
        $schedule->command(StartPendingOrdersCommand::class)->withoutOverlapping()->everyFiveMinutes();
        $schedule->command(StartOnHoldTelegramBoostOrdersCommand::class)->withoutOverlapping()->everyFifteenMinutes();
        $schedule->command(GenerateActionsForProcessingOrdersCommand::class)
            ->withoutOverlapping()
            ->everyFiveMinutes();

        // clean up completed jobs
        $schedule->command(PurgeStuckWorkerJobsCommand::class)->withoutOverlapping()->everyMinute();
        $schedule->command(PurgeOldKickCommentOrdersCommand::class, [30])->daily();

        // refills
        $schedule->command(GenerateChannelFollowersCheckActionsCommand::class)->dailyAt('12:00');
        $schedule->command(TrustpilorStartRefillChecksCommand::class)->dailyAt('11:00');
        $schedule->command(TripadvisorStartRefillChecksCommand::class)->dailyAt('11:30');

        // proxies
        $schedule->command(RefreshMobileProxiesExternalDataCommand::class)->hourly();
        $schedule->command(CheckMobileProxyBalanceCommand::class)->dailyAt('8:30');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
