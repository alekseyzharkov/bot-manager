<?php

namespace App\Networks\Trustpilot\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\AbstractPersonGenerator;

class TrustpilotPersonGenerator extends AbstractPersonGenerator
{
    public function getPerson(CountryCode $locale, Gender $gender): TrustpilotPerson
    {
        $person = $this->personGenerator->getPerson($locale, $gender);
        $displayName = $person->firstName . ' ' . $person->lastName;

        return new TrustpilotPerson(
            $person,
            $displayName,
            $locale
        );
    }
}
