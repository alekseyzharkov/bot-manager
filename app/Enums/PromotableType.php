<?php

namespace App\Enums;

use App\Models\Promotable;
use App\Networks\Coingecko\Models\CoingeckoAction;
use App\Networks\Coingecko\Models\CoingeckoCurrency;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapCurrency;
use App\Networks\Coinmarketcap\Models\CoinmarketcapPost;
use App\Networks\Coinmarketcap\Models\CoinmarketcapProfile;
use App\Networks\GooglePlay\Models\AndroidApplication;
use App\Networks\GooglePlay\Models\AndroidApplicationAction;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Kick\Models\KickChannel;
use App\Networks\Kick\Models\KickClip;
use App\Networks\Linkedin\Models\LinkedinAction;
use App\Networks\Linkedin\Models\LinkedinCompany;
use App\Networks\Linkedin\Models\LinkedinPost;
use App\Networks\Linkedin\Models\LinkedinProfile;
use App\Networks\Rutube\Models\RutubeAction;
use App\Networks\Rutube\Models\RutubeChannel;
use App\Networks\Rutube\Models\RutubeVideo;
use App\Networks\Telegram\Models\TelegramAction;
use App\Networks\Telegram\Models\TelegramChannel;
use App\Networks\Telegram\Models\TelegramMessage;
use App\Networks\Tripadvisor\Models\TripadvisorAction;
use App\Networks\Tripadvisor\Models\TripadvisorUrl;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use App\Networks\Trustpilot\Models\TrustpilotCompany;
use App\Networks\Twitch\Models\TwitchAction;
use App\Networks\Twitch\Models\TwitchChannel;
use App\Networks\Twitter\Models\TwitterAction;
use App\Networks\Twitter\Models\TwitterChannel;
use App\Networks\Twitter\Models\TwitterTweet;
use App\Networks\Vkontakte\Models\VkontakteAction;
use App\Networks\Vkontakte\Models\VkontaktePost;
use App\Networks\Vkontakte\Models\VkontakteProfile;
use App\Networks\Yappy\Models\YappyAction;
use App\Networks\Yappy\Models\YappyProfile;
use App\Networks\Yappy\Models\YappyVideo;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Networks\Youtube\Models\YoutubeChannel;
use App\Networks\Youtube\Models\YoutubeVideo;
use App\Traits\HasArrays;

enum PromotableType: string
{
    use HasArrays;

    case none = 'no_promotable';
    case youtubeChannel = 'youtube_channel';
    case youtubeVideo = 'youtube_video';
    case kickChannel = 'kick_channel';
    case kickClip = 'kick_clip';
    case yappyProfile = 'yappy_profile';
    case yappyVideo = 'yappy_video';
    case trustpilotCompany = 'trustpilot_company';
    case twitchChannel = 'twitch_channel';
    case telegramChannel = 'telegram_channel';
    case telegramMessage = 'telegram_message';
    case twitterChannel = 'twitter_channel';
    case twitterTweet = 'twitter_tweet';
    case twitterSpace = 'twitter_space';
    case linkedinCompany = 'linkedin_company';
    case linkedinProfile = 'linkedin_profile';
    case linkedinPost = 'linkedin_post';
    case coinmarketcapCurrency = 'coinmarketcap_currency';
    case coinmarketcapPost = 'coinmarketcap_post';
    case coinmarketcapProfile = 'coinmarketcap_profile';
    case androidApplication = 'android_application';
    case coingeckoCurrency = 'coingecko_currency';

    case vkontakteProfile = 'vkontakte_profile';
    case vkontaktePost = 'vkontakte_post';

    case rutubeVideo = 'rutube_video';
    case rutubeChannel = 'rutube_channel';

    case tripadvisorUrl = 'tripadvisor_url';

    public static function morphClass(Promotable $promotable): string
    {
        return match (get_class($promotable)) {
            YoutubeChannel::class => self::youtubeChannel->value,
            YoutubeVideo::class => self::youtubeVideo->value,
            KickChannel::class => self::kickChannel->value,
            KickClip::class => self::kickClip->value,
            YappyProfile::class => self::yappyProfile->value,
            YappyVideo::class => self::yappyVideo->value,
            TrustpilotCompany::class => self::trustpilotCompany->value,
            TwitchChannel::class => self::twitchChannel->value,
            TelegramChannel::class => self::telegramChannel->value,
            TelegramMessage::class => self::telegramMessage->value,
            TwitterChannel::class => self::twitterChannel->value,
            TwitterTweet::class => self::twitterTweet->value,
            LinkedinCompany::class => self::linkedinCompany->value,
            LinkedinProfile::class => self::linkedinProfile->value,
            LinkedinPost::class => self::linkedinPost->value,
            CoinmarketcapCurrency::class => self::coinmarketcapCurrency->value,
            CoinmarketcapPost::class => self::coinmarketcapPost->value,
            CoinmarketcapProfile::class => self::coinmarketcapProfile->value,
            AndroidApplication::class => self::androidApplication->value,
            CoingeckoCurrency::class => self::coingeckoCurrency->value,
            VkontakteProfile::class => self::vkontakteProfile->value,
            VkontaktePost::class => self::vkontaktePost->value,
            RutubeVideo::class => self::rutubeVideo->value,
            RutubeChannel::class => self::rutubeChannel->value,
            TripadvisorUrl::class => self::tripadvisorUrl->value,
        };
    }

    public static function actionType(Promotable $promotable): string
    {
        return match (get_class($promotable)) {
            YoutubeChannel::class,
            YoutubeVideo::class => YoutubeAction::class,
            KickChannel::class,
            KickClip::class => KickAction::class,
            YappyVideo::class,
            YappyProfile::class => YappyAction::class,
            TrustpilotCompany::class => TrustpilotAction::class,
            TwitchChannel::class => TwitchAction::class,
            TelegramChannel::class,
            TelegramMessage::class => TelegramAction::class,
            TwitterChannel::class,
            TwitterTweet::class => TwitterAction::class,
            LinkedinCompany::class,
            LinkedinProfile::class,
            LinkedinPost::class => LinkedinAction::class,
            CoinmarketcapPost::class,
            CoinmarketcapProfile::class,
            CoinmarketcapCurrency::class => CoinmarketcapAction::class,
            AndroidApplication::class => AndroidApplicationAction::class,
            CoingeckoCurrency::class => CoingeckoAction::class,
            VkontakteProfile::class,
            VkontaktePost::class => VkontakteAction::class,
            RutubeChannel::class,
            RutubeVideo::class => RutubeAction::class,
            TripadvisorUrl::class => TripadvisorAction::class,
        };
    }
}
