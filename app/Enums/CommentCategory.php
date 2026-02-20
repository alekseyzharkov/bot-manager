<?php

namespace App\Enums;

enum CommentCategory: string
{
    case music = 'music';
    case videoGames = 'video_games';
    case playThroughGames = 'play_through_games';
    case shooterGames = 'shooter_games';
    case sport = 'sport';
    case politics = 'politics';
    case religion = 'religion';
    case blogLifestyle = 'blog_lifestyle';
}
