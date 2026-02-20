<?php

namespace App\Managers;

use App\Enums\EmailStatus;
use App\Models\Email;
use Illuminate\Contracts\Database\Eloquent\Builder;

class EmailManager
{
    public function create(string $email, string $password): Email
    {
        return Email::firstOrCreate([
            'email' => $email,
            'password' => $password,
        ]);
    }

    public function selectFreeForRelation(string $relation): Builder
    {
        return Email::query()
            ->whereDoesntHave($relation)
            ->where('password', '!=', '')
            ->where('status', EmailStatus::active);
    }

    public function setInactiveStatus(Email $email): void
    {
        $email->update(['status' => EmailStatus::inactive]);
    }
}
