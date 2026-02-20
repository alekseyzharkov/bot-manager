<?php

namespace App\Networks\Tripadvisor\Enums;

enum TripadvisorReviewCheckStatus: string
{
    case new = 'new';
    case inModeration = 'moderating';
    case posted = 'posted';
    case banned = 'banned';
}
