<?php

namespace App\Enums;

use App\Http\Resources\Api\BaseResource;
use App\Networks\Coingecko\Api\Resources\CoingeckoActionResource;
use App\Networks\Coinmarketcap\Api\Resources\CoinmarketcapActionResource;
use App\Networks\Google\Api\Resources\GoogleAccountPrewarmupActionResource;
use App\Networks\Google\Api\Resources\GoogleAccountWarmupActionResource;
use App\Networks\GooglePlay\Api\Resources\AndroidApplicationActionResource;
use App\Networks\GooglePlay\Api\Resources\GooglePlayActionResource;
use App\Networks\Kick\Api\Resources\KickActionResource;
use App\Networks\Kick\Api\Resources\KickChannelFollowersCheckActionResource;
use App\Networks\Kick\Api\Resources\KickChannelStreamCheckActionResource;
use App\Networks\Linkedin\Api\Resources\LinkedinActionResource;
use App\Networks\Rutube\Api\Resources\RutubeActionResource;
use App\Networks\Telegram\Api\Resources\TelegramActionResource;
use App\Networks\Telegram\Api\Resources\TelegramAuthenticationActionResource;
use App\Networks\Telegram\Api\Resources\TelegramAuthenticationCodeActionResource;
use App\Networks\Telegram\Api\Resources\TelegramBotReferResource;
use App\Networks\Telegram\Api\Resources\TelegramFirstCommentActionResource;
use App\Networks\Tripadvisor\Api\Resources\TripadvisorActionResource;
use App\Networks\Tripadvisor\Api\Resources\TripadvisorReviewCheckActionResource;
use App\Networks\Trustpilot\Api\Resources\TrustpilotActionResource;
use App\Networks\Twitch\Api\Resources\TwitchActionResource;
use App\Networks\Twitch\Api\Resources\TwitchChannelFollowersCheckActionResource;
use App\Networks\Twitch\Api\Resources\TwitchChannelStreamCheckActionResource;
use App\Networks\Twitch\Api\Resources\TwitterChannelFollowersCheckActionResource;
use App\Networks\Twitch\Api\Resources\TwitterTweetRetweetsCheckActionResource;
use App\Networks\Twitter\Api\Resources\TwitterAccountWarmupActionResource;
use App\Networks\Twitter\Api\Resources\TwitterActionResource;
use App\Networks\Vkontakte\Api\Resources\VkontakteActionResource;
use App\Networks\Yappy\Api\Resources\YappyActionResource;
use App\Networks\Youtube\Api\Resources\YoutubeActionResource;
use App\Networks\Youtube\Api\Resources\YoutubeOrganicWarmupActionResource;

enum ActionType: string
{
    case googleAccountRegistration = 'google_account_registration_action';
    case googleAccountEnableOtp = 'google_account_enable_otp_action';
    case googleAccountPrewarmup = 'google_account_prewarmup_action';
    case googleAccountWarmup = 'google_account_warmup_action';
    case youtube = 'youtube_action';
    case youtubeOrganicWarmup = 'youtube_organic_warmup_action';
    case kickAccountRegistration = 'kick_account_registration';
    case kickChannelStreamCheck = 'kick_channel_stream_check';
    case kickChannelFollowersCheck = 'kick_channel_followers_check';
    case kick = 'kick_action';
    case yappy = 'yappy_action';
    case trustpilotAccountRegistration = 'trustpilot_account_registration';
    case trustpilot = 'trustpilot_action';
    case twitchAccountRegistration = 'twitch_account_registration';
    case twitchChannelFollowersCheck = 'twitch_channel_followers_check';
    case twitchChannelStreamCheck = 'twitch_channel_stream_check';
    case twitch = 'twitch_action';
    case telegramAccountAuthentication = 'telegram_account_authentication';
    case telegramAndroidAuthentication = 'telegram_android_authentication';
    case telegramAuthenticationCode = 'telegram_authentication_code';
    case telegram = 'telegram';
    case telegramFirstComment = 'telegram_first_comment';
    case telegramBotRefer = 'telegram_bot_refer';
    case twitterAccountRegistration = 'twitter_account_registration';
    case twitterAccountWarmup = 'twitter_account_warmup';
    case twitter = 'twitter';
    case twitterChannelFollowersCheck = 'twitter_channel_followers_check';
    case twitterTweetRetweetsCheck = 'twitter_tweet_retweets_check';
    case linkedinAccountRegistration = 'linkedin_account_registration';
    case linkedin = 'linkedin';
    case vkontakteAccountAuthentication = 'vkontakte_account_authentication';
    case coinmarketcapAccountRegistration = 'coinmarketcap_account_registration';
    case coinmarketcap = 'coinmarketcap';
    case coinmarketcapAccountWarmup = 'coinmarketcap_account_warmup';
    case androidAccountAuthentication = 'android_account_authentication';
    case androidApplication = 'android_application_action';
    case googlePlay = 'google_play';
    case coingeckoAccountRegistration = 'coingecko_account_registration';
    case coingecko = 'coingecko';
    case coingeckoAccountWarmup = 'coingecko_account_warmup';

    case vkontakte = 'vkontakte';

    case rutube = 'rutube';
    case rutubeAccountRegistration = 'rutube_account_registration';

    case tripadvisor = 'tripadvisor';
    case tripadvisorAccountRegistration = 'tripadvisor_account_registration';
    case tripadvisorReviewCheck = 'tripadvisor_review_check';

    public function priority(): int
    {
        return match ($this) {
            self::twitchChannelStreamCheck,
            self::twitchChannelFollowersCheck,
            self::kickChannelStreamCheck,
            self::kickChannelFollowersCheck => 20,
            self::telegramAuthenticationCode,
            self::telegramAndroidAuthentication,
            self::telegramAccountAuthentication => 10,
            self::telegram => 7,
            default => 5,
        };
    }

    public function resource(): string
    {
        return match ($this) {
            self::googleAccountRegistration,
            self::googleAccountEnableOtp => BaseResource::class,
            self::googleAccountPrewarmup => GoogleAccountPrewarmupActionResource::class,
            self::googleAccountWarmup => GoogleAccountWarmupActionResource::class,

            self::youtube => YoutubeActionResource::class,
            self::youtubeOrganicWarmup => YoutubeOrganicWarmupActionResource::class,

            self::kickAccountRegistration => BaseResource::class,
            self::kickChannelStreamCheck => KickChannelStreamCheckActionResource::class,
            self::kickChannelFollowersCheck=> KickChannelFollowersCheckActionResource::class,
            self::kick => KickActionResource::class,

            self::yappy => YappyActionResource::class,

            self::trustpilotAccountRegistration => BaseResource::class,
            self::trustpilot => TrustpilotActionResource::class,

            self::twitchAccountRegistration => BaseResource::class,
            self::twitchChannelFollowersCheck => TwitchChannelFollowersCheckActionResource::class,
            self::twitchChannelStreamCheck => TwitchChannelStreamCheckActionResource::class,
            self::twitch => TwitchActionResource::class,

            self::telegramAndroidAuthentication,
            self::telegramAccountAuthentication => TelegramAuthenticationActionResource::class,
            self::telegramAuthenticationCode => TelegramAuthenticationCodeActionResource::class,
            self::telegram => TelegramActionResource::class,
            self::telegramFirstComment => TelegramFirstCommentActionResource::class,
            self::telegramBotRefer => TelegramBotReferResource::class,

            self::twitterAccountRegistration => BaseResource::class,
            self::twitterAccountWarmup => TwitterAccountWarmupActionResource::class,
            self::twitter => TwitterActionResource::class,
            self::twitterChannelFollowersCheck => TwitterChannelFollowersCheckActionResource::class,
            self::twitterTweetRetweetsCheck => TwitterTweetRetweetsCheckActionResource::class,

            self::linkedinAccountRegistration => BaseResource::class,
            self::linkedin => LinkedinActionResource::class,

            self::vkontakteAccountAuthentication => BaseResource::class,

            self::coinmarketcap => CoinmarketcapActionResource::class,
            self::coinmarketcapAccountRegistration,
            self::coinmarketcapAccountWarmup => BaseResource::class,

            self::androidAccountAuthentication => BaseResource::class,
            self::androidApplication => AndroidApplicationActionResource::class,

            self::googlePlay => GooglePlayActionResource::class,

            self::coingecko => CoingeckoActionResource::class,
            self::coingeckoAccountRegistration,
            self::coingeckoAccountWarmup => BaseResource::class,

            self::vkontakte => VkontakteActionResource::class,

            self::rutubeAccountRegistration => BaseResource::class,
            self::rutube => RutubeActionResource::class,

            self::tripadvisorAccountRegistration => BaseResource::class,
            self::tripadvisor => TripadvisorActionResource::class,
            self::tripadvisorReviewCheck => TripadvisorReviewCheckActionResource::class,
        };
    }
}
