<?php

namespace App\Networks\Rutube\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Rutube\Models\RutubeChannel;

class RutubeChannelManager extends RutubeManager implements PromotableManagerContract
{
    public function getPromotable(string $url): RutubeChannel
    {
        return $this->setUrl($url)->rutubeChannel();
    }

    protected function rutubeChannel(): RutubeChannel
    {
        $rutubeChannel = RutubeChannel::where(['rutube_channel_id' => $this->rutubeChannelId])->first();
        if ($rutubeChannel) {
            return $rutubeChannel;
        }

        $rutubeChannel = new RutubeChannel();
        $rutubeChannel->rutube_channel_id = $this->rutubeChannelId;
        $rutubeChannel->save();

        return $rutubeChannel;
    }
}
