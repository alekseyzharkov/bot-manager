<?php

namespace App\Enums;

use App\Models\CustomComment;
use App\Models\ScoredReview;
use App\Networks\Coingecko\Models\CoingeckoAction;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAction;
use App\Networks\GooglePlay\Models\GooglePlayAction;
use App\Networks\Kick\Managers\Actions\KickChannelFollowersCheckManager;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Linkedin\Models\LinkedinAction;
use App\Networks\Rutube\Models\RutubeAction;
use App\Networks\Telegram\Models\TelegramAction;
use App\Networks\Telegram\Models\TelegramBotReferralsAction;
use App\Networks\Telegram\Models\TelegramFirstCommentAction;
use App\Networks\Tripadvisor\Models\TripadvisorAction;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use App\Networks\Twitch\Managers\Actions\TwitchChannelFollowersCheckManager;
use App\Networks\Twitch\Models\TwitchAction;
use App\Networks\Twitter\Managers\Actions\TwitterChannelFollowersCheckManager;
use App\Networks\Twitter\Managers\Actions\TwitterTweetRetweetsCheckManager;
use App\Networks\Twitter\Models\TwitterAction;
use App\Networks\Vkontakte\Models\VkontakteAction;
use App\Networks\Yappy\Models\YappyAction;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Traits\HasArrays;

enum ServiceType: string
{
    use HasArrays;

    case youtubeSubscribers = 'youtube_subscribers';
    case youtubeViews = 'youtube_views';
    case youtubeLikes = 'youtube_likes';
    case youtubeOrganicSubscribers = 'youtube_organic_subscribers';
    case youtubeComments = 'youtube_comments';
    case youtubeCtr = 'youtube_ctr';
    case youtubePositiveComments = 'youtube_positive_comments';

    case youtubeCommentsMusicEng = 'youtube_comments_music_eng';
    case youtubeCommentsMusicRus = 'youtube_comments_music_rus';
    case youtubeCommentsVideoGamesEng = 'youtube_comments_video_games_eng';
    case youtubeCommentsVideoGamesRus = 'youtube_comments_video_games_rus';
    case youtubeCommentsPlayThroughGamesEng = 'youtube_comments_play_through_games_eng';
    case youtubeCommentsPlayThroughGamesRus = 'youtube_comments_play_through_games_rus';
    case youtubeCommentsShooterGamesEng = 'youtube_comments_shooter_games_eng';
    case youtubeCommentsShooterGamesRus = 'youtube_comments_shooter_games_rus';
    case youtubeCommentsSportEng = 'youtube_comments_sport_eng';
    case youtubeCommentsSportRus = 'youtube_comments_sport_rus';
    case youtubeCommentsPoliticsEng = 'youtube_comments_politics_eng';
    case youtubeCommentsPoliticsRus = 'youtube_comments_politics_rus';
    case youtubeCommentsReligionEng = 'youtube_comments_religion_eng';
    case youtubeCommentsReligionRus = 'youtube_comments_religion_rus';
    case youtubeCommentsBlogEng = 'youtube_comments_blog_eng';
    case youtubeCommentsBlogRus = 'youtube_comments_blog_rus';

    case kickSubscribers = 'kick_subscribers';
    case kickComments = 'kick_comments';
    case kickPositiveComments = 'kick_positive_comments';
    case kickNegativeComments = 'kick_negative_comments';
    case kickWatchers = 'kick_watchers';
    case kickLikes = 'kick_likes';
    case kickMassLikes = 'kick_mass_likes';

    case yappySubscribers = 'yappy_subscribers';
    case yappyViews = 'yappy_views';
    case yappyLikes = 'yappy_likes';

    case trustpilotReviews = 'trustpilot_reviews';

    case twitchSubscribers = 'twitch_subscribers';
    case twitchComments = 'twitch_comments';
    case twitchPositiveComments = 'twitch_positive_comments';

    case telegramSubscribers = 'telegram_subscribers';
    case telegramComments = 'telegram_comments';
    case telegramBoosts = 'telegram_boosts';
    case telegramBoostsDay = 'telegram_boosts_day';
    case telegramBoostsWeek = 'telegram_boosts_week';
    case telegramBoostsTwoWeeks = 'telegram_boosts_two_weeks';
    case telegramBoostsMonth = 'telegram_boosts_month';
    case telegramFirstComments = 'telegram_first_comments';
    case telegramBotReferrals = 'telegram_bot_referrals';

    case twitterFollowers = 'twitter_followers';
    case twitterRetweets = 'twitter_retweets';
    case twitterLikes = 'twitter_likes';
    case twitterBookmark = 'twitter_bookmarks';
    case twitterComments = 'twitter_comments';
    case twitterListeners15 = 'twitter_listeners_15min';
    case twitterListeners30 = 'twitter_listeners_30min';
    case twitterListeners60 = 'twitter_listeners_60min';

    case linkedinCompanyFollowers = 'linkedin_company_followers';
    case linkedinProfileFollowers = 'linkedin_profile_followers';
    case linkedinPostReactions = 'linkedin_post_reactions';

    case coinmarketcapAddToWatchlist = 'coinmarketcap_add_to_watchlist';
    case coinmarketcapLikes = 'coinmarketcap_likes';
    case coinmarketcapReposts = 'coinmarketcap_reposts';
    case coinmarketcapComments = 'coinmarketcap_comments';
    case coinmarketcapFollowers = 'coinmarketcap_followers';
    case coinmarketcapPositiveVotes = 'coinmarketcap_positive_votes';
    case coinmarketcapNegativeVotes = 'coinmarketcap_negative_votes';

    case googlePlayReviews = 'googleplay_reviews';

    case coingeckoAddToWatchlist = 'coingecko_add_to_watchlist';

    case vkontakteProfileSubscribers = 'vkontakte_profile_subscribers';
    case vkontakteGroupSubscribers = 'vkontakte_group_subscribers';
    case vkontakteLikes = 'vkontakte_likes';
    case vkontakteComments = 'vkontakte_comments';
    case vkontakteReposts = 'vkontakte_reposts';

    case rutubeLikes = 'rutube_likes';
    case rutubeTops = 'rutube_tops';
    case rutubeComments = 'rutube_comments';
    case rutubeSubscribers = 'rutube_subscribers';

    case tripadvisorReviews = 'tripadvisor_reviews';

    public function promotableType(): string
    {
        return match ($this) {
            self::youtubeOrganicSubscribers,
            self::youtubeSubscribers => PromotableType::youtubeChannel->value,
            self::youtubeCtr,
            self::youtubeLikes,
            self::youtubePositiveComments,
            self::youtubeComments,
            self::youtubeCommentsMusicEng,
            self::youtubeCommentsMusicRus,
            self::youtubeCommentsVideoGamesEng,
            self::youtubeCommentsVideoGamesRus,
            self::youtubeCommentsPlayThroughGamesEng,
            self::youtubeCommentsPlayThroughGamesRus,
            self::youtubeCommentsShooterGamesEng,
            self::youtubeCommentsShooterGamesRus,
            self::youtubeCommentsSportEng,
            self::youtubeCommentsSportRus,
            self::youtubeCommentsPoliticsEng,
            self::youtubeCommentsPoliticsRus,
            self::youtubeCommentsReligionEng,
            self::youtubeCommentsReligionRus,
            self::youtubeCommentsBlogEng,
            self::youtubeCommentsBlogRus,
            self::youtubeViews => PromotableType::youtubeVideo->value,

            self::kickSubscribers,
            self::kickComments,
            self::kickPositiveComments,
            self::kickWatchers,
            self::kickNegativeComments,
            self::kickMassLikes => PromotableType::kickChannel->value,
            self::kickLikes => PromotableType::kickClip->value,

            self::yappySubscribers => PromotableType::yappyProfile->value,
            self::yappyLikes,
            self::yappyViews => PromotableType::yappyVideo->value,

            self::trustpilotReviews => PromotableType::trustpilotCompany->value,

            self::twitchComments,
            self::twitchPositiveComments,
            self::twitchSubscribers => PromotableType::twitchChannel->value,

            self::telegramComments => PromotableType::telegramMessage->value,
            self::telegramBotReferrals,
            self::telegramSubscribers,
            self::telegramBoosts,
            self::telegramBoostsDay,
            self::telegramBoostsWeek,
            self::telegramBoostsTwoWeeks,
            self::telegramBoostsMonth => PromotableType::telegramChannel->value,
            self::telegramFirstComments => PromotableType::none->value,

            self::twitterFollowers => PromotableType::twitterChannel->value,
            self::twitterComments,
            self::twitterRetweets,
            self::twitterBookmark,
            self::twitterLikes => PromotableType::twitterTweet->value,
            self::twitterListeners15,
            self::twitterListeners30,
            self::twitterListeners60 => PromotableType::twitterSpace->value,

            self::linkedinCompanyFollowers => PromotableType::linkedinCompany->value,
            self::linkedinProfileFollowers => PromotableType::linkedinProfile->value,
            self::linkedinPostReactions => PromotableType::linkedinPost->value,

            self::coinmarketcapPositiveVotes,
            self::coinmarketcapNegativeVotes,
            self::coinmarketcapAddToWatchlist => PromotableType::coinmarketcapCurrency->value,
            self::coinmarketcapComments,
            self::coinmarketcapLikes,
            self::coinmarketcapReposts => PromotableType::coinmarketcapPost->value,
            self::coinmarketcapFollowers => PromotableType::coinmarketcapProfile->value,

            self::googlePlayReviews => PromotableType::androidApplication->value,

            self::coingeckoAddToWatchlist => PromotableType::coingeckoCurrency->value,

            self::vkontakteProfileSubscribers,
            self::vkontakteGroupSubscribers => PromotableType::vkontakteProfile->value,
            self::vkontakteLikes,
            self::vkontakteComments,
            self::vkontakteReposts => PromotableType::vkontaktePost->value,

            self::rutubeLikes,
            self::rutubeTops,
            self::rutubeComments => PromotableType::rutubeVideo->value,
            self::rutubeSubscribers => PromotableType::rutubeChannel->value,

            self::tripadvisorReviews => PromotableType::tripadvisorUrl->value,
        };
    }

    public function priority(): int
    {
        return match ($this) {
            self::youtubeOrganicSubscribers,
            self::telegramBoostsWeek,
            self::telegramBoostsTwoWeeks,
            self::telegramBoostsMonth,
            self::telegramBoostsDay,
            self::telegramBoosts => 6,

            self::youtubePositiveComments,
            self::twitterListeners15,
            self::twitterListeners30,
            self::twitterListeners60,
            self::twitchComments,
            self::twitchPositiveComments,
            self::kickNegativeComments,
            self::kickComments,
            self::kickPositiveComments => 40,

            default => 5,
        };
    }

    public function actionClass(): string
    {
        return match ($this) {
            self::youtubePositiveComments,
            self::youtubeCtr,
            self::youtubeOrganicSubscribers,
            self::youtubeSubscribers,
            self::youtubeLikes,
            self::youtubeComments,
            self::youtubeCommentsMusicEng,
            self::youtubeCommentsMusicRus,
            self::youtubeCommentsVideoGamesEng,
            self::youtubeCommentsVideoGamesRus,
            self::youtubeCommentsPlayThroughGamesEng,
            self::youtubeCommentsPlayThroughGamesRus,
            self::youtubeCommentsShooterGamesEng,
            self::youtubeCommentsShooterGamesRus,
            self::youtubeCommentsSportEng,
            self::youtubeCommentsSportRus,
            self::youtubeCommentsPoliticsEng,
            self::youtubeCommentsPoliticsRus,
            self::youtubeCommentsReligionEng,
            self::youtubeCommentsReligionRus,
            self::youtubeCommentsBlogEng,
            self::youtubeCommentsBlogRus,
            self::youtubeViews => YoutubeAction::class,

            self::kickSubscribers,
            self::kickComments,
            self::kickPositiveComments,
            self::kickWatchers,
            self::kickNegativeComments,
            self::kickMassLikes,
            self::kickLikes => KickAction::class,

            self::yappySubscribers,
            self::yappyLikes,
            self::yappyViews => YappyAction::class,

            self::trustpilotReviews => TrustpilotAction::class,

            self::twitchComments,
            self::twitchPositiveComments,
            self::twitchSubscribers => TwitchAction::class,

            self::telegramComments,
            self::telegramSubscribers,
            self::telegramBoosts,
            self::telegramBoostsDay,
            self::telegramBoostsWeek,
            self::telegramBoostsTwoWeeks,
            self::telegramBoostsMonth => TelegramAction::class,
            self::telegramFirstComments => TelegramFirstCommentAction::class,
            self::telegramBotReferrals => TelegramBotReferralsAction::class,

            self::twitterListeners15,
            self::twitterListeners30,
            self::twitterListeners60,
            self::twitterComments,
            self::twitterFollowers,
            self::twitterRetweets,
            self::twitterBookmark,
            self::twitterLikes => TwitterAction::class,

            self::linkedinCompanyFollowers,
            self::linkedinProfileFollowers,
            self::linkedinPostReactions => LinkedinAction::class,

            self::coinmarketcapPositiveVotes,
            self::coinmarketcapNegativeVotes,
            self::coinmarketcapLikes,
            self::coinmarketcapAddToWatchlist,
            self::coinmarketcapReposts,
            self::coinmarketcapFollowers,
            self::coinmarketcapComments => CoinmarketcapAction::class,

            self::googlePlayReviews => GooglePlayAction::class,

            self::coingeckoAddToWatchlist => CoingeckoAction::class,

            self::vkontakteProfileSubscribers,
            self::vkontakteGroupSubscribers,
            self::vkontakteLikes,
            self::vkontakteComments,
            self::vkontakteReposts => VkontakteAction::class,

            self::rutubeLikes,
            self::rutubeTops,
            self::rutubeSubscribers,
            self::rutubeComments => RutubeAction::class,

            self::tripadvisorReviews => TripadvisorAction::class,
        };
    }

    public function commentsClass(): ?string
    {
        return match ($this) {
            self::tripadvisorReviews,
            self::trustpilotReviews,
            self::googlePlayReviews => ScoredReview::class,
            default => CustomComment::class,
        };
    }

    public function followersCheckClass(): ?string
    {
        return match ($this) {
            self::kickSubscribers => KickChannelFollowersCheckManager::class,
            self::twitchSubscribers => TwitchChannelFollowersCheckManager::class,
            self::twitterFollowers => TwitterChannelFollowersCheckManager::class,
            self::twitterRetweets => TwitterTweetRetweetsCheckManager::class,
            default => null,
        };
    }
}
