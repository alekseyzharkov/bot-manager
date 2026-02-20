<?php

namespace App\Providers;

use App\Enums\ActionType;
use App\Enums\PromotableType;
use App\Models\AndroidAccount;
use App\Models\AndroidAccountAuthenticationAction;
use App\Models\CategorisedComment;
use App\Models\CustomComment;
use App\Models\PositiveComment;
use App\Models\ScoredReview;
use App\Networks\Coingecko\Models\CoingeckoAccount;
use App\Networks\Coingecko\Models\CoingeckoAccountRegistrationAction;
use App\Networks\Coingecko\Models\CoingeckoAccountWarmupAction;
use App\Networks\Coingecko\Models\CoingeckoAction;
use App\Networks\Coingecko\Models\CoingeckoCurrency;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountRegistrationAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountWarmupAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapCurrency;
use App\Networks\Coinmarketcap\Models\CoinmarketcapPost;
use App\Networks\Coinmarketcap\Models\CoinmarketcapProfile;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Google\Models\GoogleAccountEnableOtpAction;
use App\Networks\Google\Models\GoogleAccountPrewarmupAction;
use App\Networks\Google\Models\GoogleAccountRegistrationAction;
use App\Networks\Google\Models\GoogleAccountWarmupAction;
use App\Networks\GooglePlay\Models\AndroidApplication;
use App\Networks\GooglePlay\Models\AndroidApplicationAction;
use App\Networks\GooglePlay\Models\GooglePlayAction;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickAccountRegistrationAction;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Kick\Models\KickChannel;
use App\Networks\Kick\Models\KickChannelFollowersCheckAction;
use App\Networks\Kick\Models\KickChannelStreamCheckAction;
use App\Networks\Kick\Models\KickClip;
use App\Networks\Linkedin\Models\LinkedinAccount;
use App\Networks\Linkedin\Models\LinkedinAccountRegistrationAction;
use App\Networks\Linkedin\Models\LinkedinAction;
use App\Networks\Linkedin\Models\LinkedinCompany;
use App\Networks\Linkedin\Models\LinkedinPost;
use App\Networks\Linkedin\Models\LinkedinProfile;
use App\Networks\Rutube\Models\RutubeAccount;
use App\Networks\Rutube\Models\RutubeAccountRegistrationAction;
use App\Networks\Rutube\Models\RutubeAction;
use App\Networks\Rutube\Models\RutubeChannel;
use App\Networks\Rutube\Models\RutubeVideo;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAccountAuthenticationAction;
use App\Networks\Telegram\Models\TelegramAction;
use App\Networks\Telegram\Models\TelegramAndroidAuthenticationAction;
use App\Networks\Telegram\Models\TelegramAuthenticationCodeAction;
use App\Networks\Telegram\Models\TelegramBotReferralsAction;
use App\Networks\Telegram\Models\TelegramChannel;
use App\Networks\Telegram\Models\TelegramFirstCommentAction;
use App\Networks\Telegram\Models\TelegramMessage;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;
use App\Networks\Tripadvisor\Models\TripadvisorAccountRegistrationAction;
use App\Networks\Tripadvisor\Models\TripadvisorAction;
use App\Networks\Tripadvisor\Models\TripadvisorReviewCheckAction;
use App\Networks\Tripadvisor\Models\TripadvisorUrl;
use App\Networks\Trustpilot\Models\TrustpilotAccount;
use App\Networks\Trustpilot\Models\TrustpilotAccountRegistrationAction;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use App\Networks\Trustpilot\Models\TrustpilotCompany;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitch\Models\TwitchAccountRegistrationAction;
use App\Networks\Twitch\Models\TwitchAction;
use App\Networks\Twitch\Models\TwitchChannel;
use App\Networks\Twitch\Models\TwitchChannelFollowersCheckAction;
use App\Networks\Twitch\Models\TwitchChannelStreamCheckAction;
use App\Networks\Twitter\Models\TwitterAccount;
use App\Networks\Twitter\Models\TwitterAccountRegistrationAction;
use App\Networks\Twitter\Models\TwitterAccountWarmupAction;
use App\Networks\Twitter\Models\TwitterAction;
use App\Networks\Twitter\Models\TwitterChannel;
use App\Networks\Twitter\Models\TwitterChannelFollowersCheckAction;
use App\Networks\Twitter\Models\TwitterSpace;
use App\Networks\Twitter\Models\TwitterTweet;
use App\Networks\Twitter\Models\TwitterTweetRetweetsCheckAction;
use App\Networks\Vkontakte\Models\VkontakteAccount;
use App\Networks\Vkontakte\Models\VkontakteAccountAuthenticationAction;
use App\Networks\Vkontakte\Models\VkontakteAction;
use App\Networks\Vkontakte\Models\VkontaktePost;
use App\Networks\Vkontakte\Models\VkontakteProfile;
use App\Networks\Yappy\Models\YappyAccount;
use App\Networks\Yappy\Models\YappyAction;
use App\Networks\Yappy\Models\YappyProfile;
use App\Networks\Yappy\Models\YappyVideo;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Networks\Youtube\Models\YoutubeChannel;
use App\Networks\Youtube\Models\YoutubeOrganicWarmupAction;
use App\Networks\Youtube\Models\YoutubeVideo;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class MorphMapServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Relation::enforceMorphMap([
            ActionType::googleAccountRegistration->value => GoogleAccountRegistrationAction::class,
            ActionType::googleAccountEnableOtp->value => GoogleAccountEnableOtpAction::class,
            ActionType::googleAccountPrewarmup->value => GoogleAccountPrewarmupAction::class,
            ActionType::googleAccountWarmup->value => GoogleAccountWarmupAction::class,

            ActionType::youtube->value => YoutubeAction::class,
            ActionType::youtubeOrganicWarmup->value => YoutubeOrganicWarmupAction::class,

            ActionType::kickAccountRegistration->value => KickAccountRegistrationAction::class,
            ActionType::kickChannelStreamCheck->value => KickChannelStreamCheckAction::class,
            ActionType::kickChannelFollowersCheck->value => KickChannelFollowersCheckAction::class,
            ActionType::kick->value => KickAction::class,

            ActionType::yappy->value => YappyAction::class,

            ActionType::trustpilotAccountRegistration->value => TrustpilotAccountRegistrationAction::class,
            ActionType::trustpilot->value => TrustpilotAction::class,

            ActionType::twitchAccountRegistration->value => TwitchAccountRegistrationAction::class,
            ActionType::twitchChannelFollowersCheck->value => TwitchChannelFollowersCheckAction::class,
            ActionType::twitchChannelStreamCheck->value => TwitchChannelStreamCheckAction::class,
            ActionType::twitch->value => TwitchAction::class,

            ActionType::telegramAccountAuthentication->value => TelegramAccountAuthenticationAction::class,
            ActionType::telegramAndroidAuthentication->value => TelegramAndroidAuthenticationAction::class,
            ActionType::telegram->value => TelegramAction::class,
            ActionType::telegramFirstComment->value => TelegramFirstCommentAction::class,
            ActionType::telegramBotRefer->value => TelegramBotReferralsAction::class,
            ActionType::telegramAuthenticationCode->value => TelegramAuthenticationCodeAction::class,

            ActionType::twitterAccountRegistration->value => TwitterAccountRegistrationAction::class,
            ActionType::twitterAccountWarmup->value => TwitterAccountWarmupAction::class,
            ActionType::twitter->value => TwitterAction::class,
            ActionType::twitterChannelFollowersCheck->value => TwitterChannelFollowersCheckAction::class,
            ActionType::twitterTweetRetweetsCheck->value => TwitterTweetRetweetsCheckAction::class,

            ActionType::linkedinAccountRegistration->value => LinkedinAccountRegistrationAction::class,
            ActionType::linkedin->value => LinkedinAction::class,

            ActionType::vkontakteAccountAuthentication->value => VkontakteAccountAuthenticationAction::class,

            ActionType::coinmarketcapAccountRegistration->value => CoinmarketcapAccountRegistrationAction::class,
            ActionType::coinmarketcap->value => CoinmarketcapAction::class,
            ActionType::coinmarketcapAccountWarmup->value => CoinmarketcapAccountWarmupAction::class,

            ActionType::androidAccountAuthentication->value => AndroidAccountAuthenticationAction::class,
            ActionType::androidApplication->value => AndroidApplicationAction::class,
            ActionType::googlePlay->value => GooglePlayAction::class,

            ActionType::coingeckoAccountRegistration->value => CoingeckoAccountRegistrationAction::class,
            ActionType::coingecko->value => CoingeckoAction::class,
            ActionType::coingeckoAccountWarmup->value => CoingeckoAccountWarmupAction::class,

            ActionType::vkontakte->value => VkontakteAction::class,

            ActionType::rutube->value => RutubeAction::class,
            ActionType::rutubeAccountRegistration->value => RutubeAccountRegistrationAction::class,

            ActionType::tripadvisor->value => TripadvisorAction::class,
            ActionType::tripadvisorAccountRegistration->value => TripadvisorAccountRegistrationAction::class,
            ActionType::tripadvisorReviewCheck->value => TripadvisorReviewCheckAction::class,
        ]);

        Relation::enforceMorphMap([
            PromotableType::youtubeChannel->value => YoutubeChannel::class,
            PromotableType::youtubeVideo->value => YoutubeVideo::class,

            PromotableType::kickChannel->value => KickChannel::class,
            PromotableType::kickClip->value => KickClip::class,

            PromotableType::yappyProfile->value => YappyProfile::class,
            PromotableType::yappyVideo->value => YappyVideo::class,

            PromotableType::trustpilotCompany->value => TrustpilotCompany::class,

            PromotableType::twitchChannel->value => TwitchChannel::class,

            PromotableType::telegramChannel->value => TelegramChannel::class,
            PromotableType::telegramMessage->value => TelegramMessage::class,

            PromotableType::twitterChannel->value => TwitterChannel::class,
            PromotableType::twitterTweet->value => TwitterTweet::class,
            PromotableType::twitterSpace->value => TwitterSpace::class,

            PromotableType::linkedinCompany->value => LinkedinCompany::class,
            PromotableType::linkedinProfile->value => LinkedinProfile::class,
            PromotableType::linkedinPost->value => LinkedinPost::class,

            PromotableType::coinmarketcapCurrency->value => CoinmarketcapCurrency::class,
            PromotableType::coinmarketcapPost->value => CoinmarketcapPost::class,
            PromotableType::coinmarketcapProfile->value => CoinmarketcapProfile::class,

            PromotableType::androidApplication->value => AndroidApplication::class,

            PromotableType::coingeckoCurrency->value => CoingeckoCurrency::class,

            PromotableType::vkontakteProfile->value => VkontakteProfile::class,
            PromotableType::vkontaktePost->value => VkontaktePost::class,

            PromotableType::rutubeVideo->value => RutubeVideo::class,
            PromotableType::rutubeChannel->value => RutubeChannel::class,

            PromotableType::tripadvisorUrl->value => TripadvisorUrl::class,
        ]);

        Relation::enforceMorphMap([
            'google_account' => GoogleAccount::class,
            'kick_account' => KickAccount::class,
            'yappy_account' => YappyAccount::class,
            'trustpilot_account' => TrustpilotAccount::class,
            'twitch_account' => TwitchAccount::class,
            'telegram_account' => TelegramAccount::class,
            'twitter_account' => TwitterAccount::class,
            'linkedin_account' => LinkedinAccount::class,
            'vkontakte_account' => VkontakteAccount::class,
            'coinmarketcap_account' => CoinmarketcapAccount::class,
            'android_account' => AndroidAccount::class,
            'coingecko_account' => CoingeckoAccount::class,
            'rutube_account' => RutubeAccount::class,
            'tripadvisor_account' => TripadvisorAccount::class,
        ]);

        Relation::enforceMorphMap([
            'custom_comment' => CustomComment::class,
            'positive_comment' => PositiveComment::class,
            'scored_review' => ScoredReview::class,
            'categorised_comment' => CategorisedComment::class,
        ]);
    }
}
