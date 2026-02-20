<?php

namespace App\Networks\Youtube\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Youtube\Models\YoutubeVideo;

class YoutubeVideoManager extends YoutubeManager implements PromotableManagerContract
{
    public function getPromotable(string $url): YoutubeVideo
    {
        return $this->setUrl($url)->youtubeVideo();
    }

    private function youtubeVideo(): YoutubeVideo
    {
        $youtubeVideo = YoutubeVideo::where(['youtube_video_id' => $this->youtubeVideoId])->first();
        if ($youtubeVideo) {
            return $youtubeVideo;
        }

        $youtubeVideo = new YoutubeVideo();
        $youtubeVideo->youtube_video_id = $this->youtubeVideoId;
        $youtubeVideo->video_info = $this->videoInfo();
        $youtubeVideo->youtubeChannel()->associate($this->youtubeChannel());
        $youtubeVideo->save();

        return $youtubeVideo;
    }
}
