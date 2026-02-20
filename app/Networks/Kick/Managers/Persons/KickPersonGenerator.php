<?php

namespace App\Networks\Kick\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;
use Illuminate\Support\Str;

class KickPersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): KickPerson
    {
        $person = $this->personGenerator->getPerson($locale, $gender);
        $username = $person->nickName;
        $password = Str::random(5) . '&B#f$' . Str::random(4) . random_int(1, 9);

        return new KickPerson(
            $person,
            $username,
            $password
        );
    }
}
