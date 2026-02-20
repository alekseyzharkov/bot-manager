<?php

namespace App\Networks\Rutube\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;
use Illuminate\Support\Str;

class RutubePersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): RutubePerson
    {
        $person = $this->personGenerator->getPerson($locale, $gender);
        $password = Str::random(12);

        return new RutubePerson(
            $person,
            $password
        );
    }
}
