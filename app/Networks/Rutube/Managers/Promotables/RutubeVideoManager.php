<?php

namespace App\Networks\Rutube\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Rutube\Models\RutubeVideo;

class RutubeVideoManager extends RutubeManager implements PromotableManagerContract
{
    public function getPromotable(string $url): RutubeVideo
    {
        return $this->setUrl($url)->rutubeVideo();
    }

    protected function rutubeVideo(): RutubeVideo
    {
        $rutubeVideo = RutubeVideo::where(['rutube_video_id' => $this->rutubeVideoId])->first();
        if ($rutubeVideo) {
            return $rutubeVideo;
        }

        $rutubeVideo = new RutubeVideo();
        $rutubeVideo->rutube_video_id = $this->rutubeVideoId;
        $rutubeVideo->save();

        return $rutubeVideo;
    }
}
