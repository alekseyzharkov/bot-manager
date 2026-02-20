<?php

namespace App\Managers;

use App\Models\Nickname;
use Illuminate\Contracts\Database\Eloquent\Builder;

class NicknameManager
{
    public function create(string $nickname): Nickname
    {
        return Nickname::firstOrCreate([
            'nickname' => $nickname,
        ]);
    }

    public function selectFreeForRelation(string $relation): Builder
    {
        return Nickname::query()->whereDoesntHave($relation);
    }
}
