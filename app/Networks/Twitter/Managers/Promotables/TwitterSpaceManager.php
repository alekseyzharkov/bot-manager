<?php

namespace App\Networks\Twitter\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Twitter\Models\TwitterSpace;

class TwitterSpaceManager extends TwitterManager implements PromotableManagerContract
{
    public function getPromotable(string $url): TwitterSpace
    {
        return $this->setUrl($url)->twitterSpace();
    }

    protected function twitterSpace(): TwitterSpace
    {
        $twitterSpace = TwitterSpace::where(['twitter_space_id' => $this->twitterSpaceId])->first();
        if ($twitterSpace) {
            return $twitterSpace;
        }

        $twitterSpace = new TwitterSpace();
        $twitterSpace->twitter_space_id = $this->twitterSpaceId;
        $twitterSpace->save();

        return $twitterSpace;
    }
}
