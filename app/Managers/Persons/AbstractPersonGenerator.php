<?php

namespace App\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;

abstract class AbstractPersonGenerator
{
    abstract public function getPerson(CountryCode $locale, Gender $gender): Personable;

    public function __construct(public PersonGenerator $personGenerator)
    {
    }
}
