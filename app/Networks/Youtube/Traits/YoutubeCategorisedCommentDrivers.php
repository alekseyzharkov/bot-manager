<?php

namespace App\Networks\Youtube\Traits;

use App\Enums\CommentCategory;
use App\Enums\CountryCode;
use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeCategorisedComments;

trait YoutubeCategorisedCommentDrivers
{
    protected function createYoutubeCommentsMusicEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::music)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsMusicRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::music)
            ->setCountryCode(CountryCode::ru);
    }

    protected function createYoutubeCommentsVideoGamesEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::videoGames)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsVideoGamesRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::videoGames)
            ->setCountryCode(CountryCode::ru);
    }

    protected function createYoutubeCommentsPlayThroughGamesEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::playThroughGames)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsPlayThroughGamesRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::playThroughGames)
            ->setCountryCode(CountryCode::ru);
    }

    protected function createYoutubeCommentsShooterGamesEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::shooterGames)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsShooterGamesRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::shooterGames)
            ->setCountryCode(CountryCode::ru);
    }

    protected function createYoutubeCommentsSportEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::sport)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsSportRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::sport)
            ->setCountryCode(CountryCode::ru);
    }

    protected function createYoutubeCommentsPoliticsEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::politics)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsPoliticsRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::politics)
            ->setCountryCode(CountryCode::ru);
    }

    protected function createYoutubeCommentsReligionEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::religion)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsReligionRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::religion)
            ->setCountryCode(CountryCode::ru);
    }


    protected function createYoutubeCommentsBlogEngDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::blogLifestyle)
            ->setCountryCode(CountryCode::en);
    }

    protected function createYoutubeCommentsBlogRusDriver(): ServiceTypeContract
    {
        return app(YoutubeCategorisedComments::class)
            ->setCategory(CommentCategory::blogLifestyle)
            ->setCountryCode(CountryCode::ru);
    }
}
