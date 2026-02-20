<?php

namespace App\Networks\Yappy\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Yappy\Models\YappyVideo;

class YappyVideoManager extends YappyManager implements PromotableManagerContract
{
    public function getPromotable(string $url): YappyVideo
    {
        return $this->setUrl($url)->yappyVideo();
    }

    private function yappyVideo(): YappyVideo
    {
        $yappyVideo = YappyVideo::where(['yappy_video_id' => $this->yappyVideoId])->first();
        if ($yappyVideo) {
            return $yappyVideo;
        }

        $yappyVideo = new YappyVideo();
        $yappyVideo->yappy_video_id = $this->yappyVideoId;
        $yappyVideo->save();

        return $yappyVideo;
    }
}
