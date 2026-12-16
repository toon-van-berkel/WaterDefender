<?php

namespace App\Support;

class DonationImpact
{
    public static function bottlesForEuros(float $euros): int
    {
        return (int) round($euros * config('donation-impact.bottles_per_euro'));
    }

    public static function kilogramsForBottles(int $bottles): float
    {
        return $bottles * config('donation-impact.kilograms_per_bottle');
    }

    public static function eurosForBottles(int $bottles): float
    {
        return round($bottles / config('donation-impact.bottles_per_euro'), 2);
    }
}
