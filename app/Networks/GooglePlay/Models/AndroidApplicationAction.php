<?php

namespace App\Networks\GooglePlay\Models;

use App\Enums\ActionType;
use App\Models\AndroidAccountAbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AndroidApplicationAction extends AndroidAccountAbstractAction
{
    public $timestamps = false;

    protected $fillable = [
        'should_install',
    ];

    protected $casts = [
        'should_install' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::androidApplication;
    }

    public function androidAccountApplication(): BelongsTo
    {
        return $this->belongsTo(AndroidAccountApplication::class);
    }
}
