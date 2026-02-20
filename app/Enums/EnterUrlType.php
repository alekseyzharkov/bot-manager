<?php

namespace App\Enums;

enum EnterUrlType: string
{
    case channelPage = 'channel_page';
    case videoPage = 'video_page';
    case anotherVideoPage = 'another_video_page';
    case index = 'index';
}
