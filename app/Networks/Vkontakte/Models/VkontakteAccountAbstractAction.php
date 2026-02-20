<?php

namespace App\Networks\Vkontakte\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class VkontakteAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'vkontakte_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(VkontakteAccount::class, 'vkontakte_account_id');
    }
}
