<?php

namespace App\Networks\Rutube\Managers\Persons;

use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class RutubePerson implements Personable
{
    public function __construct(public Person $person, public string $password)
    {
    }
}
