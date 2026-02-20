<?php

namespace App\Managers\Persons;

use App\Enums\CountryCode;
use App\Enums\Gender;
use Carbon\Carbon;

class PersonGenerator
{
    private const MIN_AGE = 21;
    private const MAX_AGE = 45;

    public function getPerson(CountryCode $locale, Gender $gender): Person
    {
        $names = $this->readFile($locale->value);
        $nickNames = array_rand($names['partial_nick_name'], 2);
        $firstName = $this->firstName($names, $gender);
        $lastName = $this->lastName($names, $gender);

        return new Person(
            $firstName,
            $lastName,
            $names['partial_nick_name'][$nickNames[0]]
            . strtoupper($this->randomStr(random_int(1, 3)))
            . $names['partial_nick_name'][$nickNames[1]],
            $gender,
            $locale,
            Carbon::now()->subDays(random_int(365 * self::MIN_AGE, 365 * self::MAX_AGE)),
        );
    }

    public function namesFromEnLocale(Gender $gender): array
    {
        $names = $this->readFile(CountryCode::en->value);

        return [
            $this->firstName($names, $gender),
            $this->lastName($names),
        ];
    }

    private function firstName(array $names, Gender $gender = null)
    {
        $gender = $gender?->value ?? '';

        return $names['first_name_' . $gender][array_rand($names['first_name_' . $gender])];
    }

    private function lastName(array $names, Gender $gender = null)
    {
        $gender = $gender?->value ?? '';

        return $names['last_name_' . $gender][array_rand($names['last_name_' . $gender])];
    }

    private function readFile(string $locale)
    {
        $file = file_get_contents(resource_path('/names/' . $locale . '.json'));

        return json_decode($file, true);
    }

    private function randomStr(int $length): string
    {
        $characters = '_0123456789_abcdefghijklmnopqrstuvwxyz_ABCDEFGHIJKLMNOPQRSTUVWXYZ_';
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }

        return $randomString;
    }
}
