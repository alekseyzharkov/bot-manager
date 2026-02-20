<?php

namespace App\Networks\Vkontakte\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Vkontakte\Models\VkontaktePost;

class VkontaktePostManager extends VkontakteManager implements PromotableManagerContract
{
    public function getPromotable(string $url): VkontaktePost
    {
        return $this->setUrl($url)->vkontaktePost();
    }

    private function vkontaktePost(): VkontaktePost
    {
        $vkontaktePost = VkontaktePost::where(['vkontakte_post_id' => $this->vkontaktePostId])->first();
        if ($vkontaktePost) {
            return $vkontaktePost;
        }

        $vkontaktePost = new VkontaktePost();
        $vkontaktePost->vkontakte_post_id = $this->vkontaktePostId;
        $vkontaktePost->vkontakteProfile()->associate($this->vkontakteProfile());
        $vkontaktePost->save();

        return $vkontaktePost;
    }
}
