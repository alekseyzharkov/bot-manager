<?php

namespace App\Networks\Kick\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Kick\Models\KickClip;

class KickClipManager extends KickManager implements PromotableManagerContract
{
    public function getPromotable(string $url): KickClip
    {
        return $this->setUrl($url)->kickClip();
    }

    private function kickClip(): KickClip
    {
        $kickClip = KickClip::where(['kick_clip_id' => $this->kickClipId])->first();
        if ($kickClip) {
            return $kickClip;
        }

        $kickClip = new KickClip();
        $kickClip->kick_clip_id = $this->kickClipId;
        $kickClip->kickChannel()->associate($this->kickChannel());
        $kickClip->save();

        return $kickClip;
    }
}
