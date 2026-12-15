<?php

namespace App\Support;

use Symfony\Component\Intl\Countries;

class DonationCountries
{
    /** @return array<string, string> */
    public static function options(): array
    {
        return Countries::getNames('en');
    }

    public static function detect(): string
    {
        $country = strtoupper(trim((string) request()->header('CF-IPCountry')));

        if (Countries::exists($country)) {
            return $country;
        }

        return app()->environment('local', 'testing') ? 'NL' : '';
    }
}
