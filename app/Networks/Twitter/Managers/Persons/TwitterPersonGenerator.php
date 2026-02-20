<?php

namespace App\Networks\Twitter\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;
use Illuminate\Support\Str;

class TwitterPersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): TwitterPerson
    {
        $person = $this->personGenerator->getPerson($locale, $gender);
        $login = Str::lower(
            Str::slug($person->firstName) . Str::slug($person->lastName)  . random_int(1, 9)
            . $person->dateOfBirth->year
        );
        $password = Str::random(16);

        return new TwitterPerson(
            $person,
            $login,
            $password
        );
    }
}
