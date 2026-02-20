<?php

namespace App\Networks\Yappy\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;

class YappyPersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): YappyPerson
    {
        return new YappyPerson(
            $this->personGenerator->getPerson($locale, $gender)
        );
    }
}
