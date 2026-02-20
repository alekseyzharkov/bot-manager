<?php

namespace App\Networks\Telegram\Enums;

enum TelegramAccountBoostStatus: string
{
    case frozen = 'frozen';
    case free = 'free';
    case booked = 'booked';
    case deployed = 'deployed';
}
