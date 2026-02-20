<?php

namespace App\Networks\Vkontakte\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VkontaktePost extends Promotable
{
    public $fillable = [
        'vkontakte_post_id',
        'vkontakte_profile_id',
    ];

    public function vkontakteProfile(): BelongsTo
    {
        return $this->belongsTo(VkontakteProfile::class);
    }
}
