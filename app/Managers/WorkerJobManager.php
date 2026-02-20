<?php

namespace App\Managers;

use App\Enums\WorkerJobStatus;
use App\Exceptions\Handler;
use App\Models\AndroidAccount;
use App\Models\AndroidAccountAuthenticationAction;
use App\Models\WorkerJob;
use App\Networks\Coingecko\Models\CoingeckoAccount;
use App\Networks\Coingecko\Models\CoingeckoAccountRegistrationAction;
use App\Networks\Coingecko\Models\CoingeckoAccountWarmupAction;
use App\Networks\Coingecko\Models\CoingeckoAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountRegistrationAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountWarmupAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAction;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Google\Models\GoogleAccountEnableOtpAction;
use App\Networks\Google\Models\GoogleAccountPrewarmupAction;
use App\Networks\Google\Models\GoogleAccountRegistrationAction;
use App\Networks\Google\Models\GoogleAccountWarmupAction;
use App\Networks\GooglePlay\Models\AndroidApplicationAction;
use App\Networks\GooglePlay\Models\GooglePlayAction;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickAccountRegistrationAction;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Kick\Models\KickChannelFollowersCheckAction;
use App\Networks\Kick\Models\KickChannelStreamCheckAction;
use App\Networks\Rutube\Models\RutubeAccount;
use App\Networks\Rutube\Models\RutubeAccountRegistrationAction;
use App\Networks\Rutube\Models\RutubeAction;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAccountAuthenticationAction;
use App\Networks\Telegram\Models\TelegramAction;
use App\Networks\Telegram\Models\TelegramBotReferralsAction;
use App\Networks\Telegram\Models\TelegramFirstCommentAction;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;
use App\Networks\Tripadvisor\Models\TripadvisorAccountRegistrationAction;
use App\Networks\Tripadvisor\Models\TripadvisorAction;
use App\Networks\Tripadvisor\Models\TripadvisorReviewCheckAction;
use App\Networks\Trustpilot\Models\TrustpilotAccount;
use App\Networks\Trustpilot\Models\TrustpilotAccountRegistrationAction;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitch\Models\TwitchAccountRegistrationAction;
use App\Networks\Twitch\Models\TwitchAction;
use App\Networks\Twitch\Models\TwitchChannelFollowersCheckAction;
use App\Networks\Twitch\Models\TwitchChannelStreamCheckAction;
use App\Networks\Twitter\Models\TwitterAccount;
use App\Networks\Twitter\Models\TwitterAccountRegistrationAction;
use App\Networks\Twitter\Models\TwitterAccountWarmupAction;
use App\Networks\Twitter\Models\TwitterAction;
use App\Networks\Twitter\Models\TwitterChannelFollowersCheckAction;
use App\Networks\Twitter\Models\TwitterTweetRetweetsCheckAction;
use App\Networks\Vkontakte\Models\VkontakteAccount;
use App\Networks\Vkontakte\Models\VkontakteAccountAuthenticationAction;
use App\Networks\Vkontakte\Models\VkontakteAction;
use App\Networks\Yappy\Models\YappyAccount;
use App\Networks\Yappy\Models\YappyAction;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Networks\Youtube\Models\YoutubeOrganicWarmupAction;
use Illuminate\Support\Facades\DB;
use Throwable;

class WorkerJobManager
{
    public const GOOGLE_ACCOUNT_ACTIONS = [
        GoogleAccountPrewarmupAction::class,
        GoogleAccountRegistrationAction::class,
        GoogleAccountEnableOtpAction::class,
        GoogleAccountWarmupAction::class,
        YoutubeAction::class,
        YoutubeOrganicWarmupAction::class,
        GooglePlayAction::class,
    ];

    public const KICK_ACCOUNT_ACTIONS = [
        KickAccountRegistrationAction::class,
        KickAction::class,
        KickChannelFollowersCheckAction::class,
        KickChannelStreamCheckAction::class,
    ];

    public const YAPPY_ACCOUNT_ACTIONS = [
        YappyAction::class,
    ];

    public const TRUSTPILOT_ACCOUNT_ACTIONS = [
        TrustpilotAccountRegistrationAction::class,
        TrustpilotAction::class,
    ];

    public const TWITCH_ACCOUNT_ACTIONS = [
        TwitchAccountRegistrationAction::class,
        TwitchAction::class,
        TwitchChannelFollowersCheckAction::class,
        TwitchChannelStreamCheckAction::class,
    ];

    public const TELEGRAM_ACCOUNT_ACTIONS = [
        TelegramAccountAuthenticationAction::class,
        TelegramAction::class,
        TelegramFirstCommentAction::class,
        TelegramBotReferralsAction::class,
    ];

    public const TWITTER_ACCOUNT_ACTIONS = [
        TwitterAccountRegistrationAction::class,
        TwitterAccountWarmupAction::class,
        TwitterAction::class,
        TwitterChannelFollowersCheckAction::class,
        TwitterTweetRetweetsCheckAction::class,
    ];

    public const VKONTAKTE_ACCOUNT_ACTIONS = [
        VkontakteAccountAuthenticationAction::class,
        VkontakteAction::class,
    ];

    public const COINMARKETCAP_ACCOUNT_ACTIONS = [
        CoinmarketcapAccountRegistrationAction::class,
        CoinmarketcapAction::class,
        CoinmarketcapAccountWarmupAction::class,
    ];

    public const ANDROID_ACCOUNT_ACTIONS = [
        AndroidAccountAuthenticationAction::class,
        AndroidApplicationAction::class,
    ];

    public const COINGECKO_ACCOUNT_ACTIONS = [
        CoingeckoAccountRegistrationAction::class,
        CoingeckoAction::class,
        CoingeckoAccountWarmupAction::class,
    ];

    public const RUTUBE_ACCOUNT_ACTIONS = [
        RutubeAccountRegistrationAction::class,
        RutubeAction::class,
    ];

    public const TRIPADVISOR_ACCOUNT_ACTIONS = [
        TripadvisorAccountRegistrationAction::class,
        TripadvisorAction::class,
        TripadvisorReviewCheckAction::class,
    ];

    public const ACCOUNT_ACTION_CLASSES = [
        GoogleAccount::class => self::GOOGLE_ACCOUNT_ACTIONS,
        KickAccount::class => self::KICK_ACCOUNT_ACTIONS,
        YappyAccount::class => self::YAPPY_ACCOUNT_ACTIONS,
        TrustpilotAccount::class => self::TRUSTPILOT_ACCOUNT_ACTIONS,
        TwitchAccount::class => self::TWITCH_ACCOUNT_ACTIONS,
        TelegramAccount::class => self::TELEGRAM_ACCOUNT_ACTIONS,
        TwitterAccount::class => self::TWITTER_ACCOUNT_ACTIONS,
        AndroidAccount::class => self::ANDROID_ACCOUNT_ACTIONS,
        VkontakteAccount::class => self::VKONTAKTE_ACCOUNT_ACTIONS,
        CoinmarketcapAccount::class => self::COINMARKETCAP_ACCOUNT_ACTIONS,
        CoingeckoAccount::class => self::COINGECKO_ACCOUNT_ACTIONS,
        RutubeAccount::class => self::RUTUBE_ACCOUNT_ACTIONS,
        TripadvisorAccount::class => self::TRIPADVISOR_ACCOUNT_ACTIONS,
    ];

    private const RESET_NEW_STATUS_TIME_SHIFT_MINUTES = 3;

    private WorkerJob $workerJob;

    public function setWorkerJob(WorkerJob $workerJob): self
    {
        $this->workerJob = $workerJob;

        return $this;
    }

    public function complete(?int $basExecutionTimeSeconds = null): void
    {
        $this->workerJob->status = WorkerJobStatus::completed;
        $this->workerJob->ended_at = now();
        $this->workerJob->bas_execution_time_seconds = $basExecutionTimeSeconds;
        $this->workerJob->save();

        app(ThreadsManager::class)->removeThread($this->workerJob);
    }

    public function refresh(int $minutes = self::RESET_NEW_STATUS_TIME_SHIFT_MINUTES): void
    {
        if (!$this->workerJob->isNewable()) {
            return;
        }

        $this->workerJob->status = WorkerJobStatus::new;
        $this->workerJob->planned_at
            = $this->workerJob->planned_at->addMinutes($minutes);
        $this->workerJob->save();

        app(ThreadsManager::class)->removeThread($this->workerJob);
    }

    public function keepWorking(): void
    {
        $this->workerJob->started_at = now();
        $this->workerJob->save();
    }

    public function shadow(): void
    {
        if ($this->workerJob->status !== WorkerJobStatus::inProcess) {
            return;
        }

        $this->workerJob->status = WorkerJobStatus::shadowProcess;
        $this->workerJob->save();

        $order = $this->workerJob->action->orders->first();
        app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->manageShadowWorkerJob($this->workerJob);

        app(ThreadsManager::class)->removeThread($this->workerJob);
    }

    public function setFailed(): void
    {
        $this->workerJob->status = WorkerJobStatus::failed;
        $this->workerJob->save();

        app(ThreadsManager::class)->removeThread($this->workerJob);
    }

    public function setInProcess(): void
    {
        $this->workerJob->started_at = now();
        $this->workerJob->status = WorkerJobStatus::inProcess;
        $this->workerJob->save();
    }

    public function deleteWithDependencies(): void
    {
        try {
            DB::beginTransaction();

            $action = $this->workerJob->action;
            if ($action->orders) {
                $action->orders()->detach();
            }
            if ($action->youtubeChannels) {
                $action->youtubeChannels()->detach();
            }
            $action->delete();

            $this->workerJob->errors()->delete();
            $this->workerJob->delete();

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            app(Handler::class)->report($exception);
        }
    }
}
