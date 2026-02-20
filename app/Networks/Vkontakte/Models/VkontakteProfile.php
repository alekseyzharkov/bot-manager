<?php

namespace App\Networks\Vkontakte\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VkontakteProfile extends Promotable
{
    public $fillable = [
        'vkontakte_profile_name',
    ];

    public function vkontaktePosts(): HasMany
    {
        return $this->hasMany(VkontaktePost::class);
    }
}
