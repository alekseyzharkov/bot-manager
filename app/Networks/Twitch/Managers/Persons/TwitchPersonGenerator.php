<?php

namespace App\Networks\Twitch\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;
use Illuminate\Support\Str;

class TwitchPersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): TwitchPerson
    {
        $person = $this->personGenerator->getPerson($locale, $gender);
        $password = Str::random(5) . '&B#f$' . Str::random(4) . random_int(1, 9);

        return new TwitchPerson(
            $person,
            $password
        );
    }
}
