<?php

namespace App\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use Carbon\Carbon;

class Person
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $nickName,
        public Gender $gender,
        public CountryCode $locale,
        public Carbon $dateOfBirth
    ) {
    }
}
