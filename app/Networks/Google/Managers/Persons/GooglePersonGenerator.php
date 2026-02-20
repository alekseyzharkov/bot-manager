<?php

namespace App\Networks\Google\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;
use Illuminate\Support\Str;

class GooglePersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): GooglePerson
    {
        $name = $this->personGenerator->getPerson($locale, $gender);
        $login = Str::lower(
            Str::slug($name->firstName) . '.' . Str::slug($name->lastName)  . random_int(1, 9)
            . $name->dateOfBirth->year
        );
        $password = Str::random(16);

        return new GooglePerson(
            $name,
            $login,
            $password
        );
    }
}
