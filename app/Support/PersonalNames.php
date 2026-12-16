<?php

namespace App\Support;

class PersonalNames
{
    /** @return array<int, string> */
    public static function rules(): array
    {
        return ['required', 'string', 'max:100', 'regex:/[^\s\p{Z}]/u'];
    }

    public static function fullName(string $firstName, string $lastName): string
    {
        return trim($firstName).' '.trim($lastName);
    }
}
