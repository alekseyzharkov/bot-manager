<?php

namespace App\Enums;

use App\Traits\HasArrays;
use Illuminate\Support\Collection;

enum WorkerRoles: string
{
    use HasArrays;

    case googleAccountWarmup = 'google_account_warmup';
    case googleAccountRegister = 'google_account_register';

    case youtubeCommon = 'youtube_common';
    case youtubeOrganic = 'youtube_organic';

    case kickRegister = 'kick_register';
    case kickCommon = 'kick_common';

    case yappyCommon = 'yappy_common';

    case trustpilotRegister = 'trustpilot_register';
    case trustpilotCommon = 'trustpilot_common';

    case twitchRegister = 'twitch_register';
    case twitchCommon = 'twitch_common';

    case telegramAuthentication = 'telegram_authentication';
    case telegramAndroidAuthentication = 'telegram_android_authentication';
    case telegramCommon = 'telegram_common';
    case telegramAndroid = 'telegram_android';
    case telegramFirstComment = 'telegram_first_comment';

    case twitterRegister = 'twitter_register';
    case twitterCommon = 'twitter_common';

    case linkedinRegister = 'linkedin_register';
    case linkedinCommon = 'linkedin_common';

    case vkontakteAuthentication = 'vkontakte_authentication';
    case vkontakteCommon = 'vkontakte_common';

    case coinmarketcapRegister = 'coinmarketcap_register';
    case coinmarketcap = 'coinmarketcap_common';

    case androidCommon = 'android_common';

    case coingeckoRegister = 'coingecko_register';
    case coingecko = 'coingecko_common';

    case rutubeRegister = 'rutube_register';
    case rutubeCommon = 'rutube_common';

    case tripadvisorRegister = 'tripadvisor_register';
    case tripadvisorCommon = 'tripadvisor_common';

    public function actionTypes(): array
    {
        return match ($this) {
            self::googleAccountWarmup => [
                ActionType::googleAccountPrewarmup,
                ActionType::googleAccountWarmup,
            ],
            self::googleAccountRegister => [
                ActionType::googleAccountRegistration,
                ActionType::googleAccountEnableOtp,
            ],
            self::youtubeCommon => [ActionType::youtube],
            self::youtubeOrganic => [ActionType::youtubeOrganicWarmup],
            self::kickRegister => [ActionType::kickAccountRegistration],
            self::kickCommon => [
                ActionType::kick,
                ActionType::kickChannelStreamCheck,
                ActionType::kickChannelFollowersCheck,
            ],
            self::yappyCommon => [ActionType::yappy],
            self::trustpilotRegister => [ActionType::trustpilotAccountRegistration],
            self::trustpilotCommon => [ActionType::trustpilot],
            self::twitchRegister => [ActionType::twitchAccountRegistration],
            self::twitchCommon => [
                ActionType::twitch,
                ActionType::twitchChannelFollowersCheck,
                ActionType::twitchChannelStreamCheck,
            ],
            self::telegramAuthentication => [ActionType::telegramAccountAuthentication],
            self::telegramCommon => [ActionType::telegram],
            self::twitterRegister => [ActionType::twitterAccountRegistration],
            self::twitterCommon => [
                ActionType::twitter,
                ActionType::twitterAccountWarmup,
                ActionType::twitterChannelFollowersCheck,
                ActionType::twitterTweetRetweetsCheck,
            ],
            self::linkedinRegister => [ActionType::linkedinAccountRegistration],
            self::linkedinCommon => [ActionType::linkedin],
            self::vkontakteAuthentication => [ActionType::vkontakteAccountAuthentication],
            self::vkontakteCommon => [ActionType::vkontakte],
            self::coinmarketcapRegister => [ActionType::coinmarketcapAccountRegistration],
            self::coinmarketcap => [
                ActionType::coinmarketcap,
                ActionType::coinmarketcapAccountWarmup,
            ],
            self::androidCommon => [
                ActionType::androidAccountAuthentication,
                ActionType::androidApplication,
                ActionType::googlePlay,
            ],
            self::coingeckoRegister => [ActionType::coingeckoAccountRegistration],
            self::coingecko => [
                ActionType::coingecko,
                ActionType::coingeckoAccountWarmup,
            ],
            self::telegramFirstComment => [
                ActionType::telegramFirstComment,
            ],
            self::telegramAndroid => [
                ActionType::telegramBotRefer,
            ],
            self::telegramAndroidAuthentication => [
                ActionType::telegramAuthenticationCode,
                ActionType::telegramAndroidAuthentication,
            ],
            self::rutubeRegister => [
                ActionType::rutubeAccountRegistration,
            ],
            self::rutubeCommon => [
                ActionType::rutube,
            ],
            self::tripadvisorRegister => [
                ActionType::tripadvisorAccountRegistration,
            ],
            self::tripadvisorCommon => [
                ActionType::tripadvisor,
                ActionType::tripadvisorReviewCheck,
            ],
        };
    }

    public static function activeRoles(): Collection
    {
        return collect(self::all())->flip()->except([
            self::googleAccountRegister->value,
            self::yappyCommon->value,
            self::linkedinRegister->value,
            self::linkedinCommon->value,
            self::vkontakteAuthentication->value,
            self::vkontakteCommon->value,
            self::androidCommon->value,
            self::telegramAndroid->value,
            self::telegramAndroidAuthentication->value,
            self::twitchRegister->value,
        ])->flip()->values();
    }
}
