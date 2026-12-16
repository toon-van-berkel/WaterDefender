<?php

namespace App\Livewire\Forms\Donations;

use App\Services\StripeCheckoutService;
use Livewire\Form;

class DonationAmountForm extends Form
{
    public ?float $amount = 10;

    public string $frequency = 'one_time';

    public string $currency = 'EUR';

    /** @return array<string, list<string>> */
    protected function rules(): array
    {
        return [
            'amount' => self::amountRules(),
            'frequency' => ['required', 'in:one_time,monthly'],
            'currency' => ['required', 'in:EUR'],
        ];
    }

    /** @return list<string> */
    public static function amountRules(): array
    {
        return [
            'required', 'numeric', 'decimal:0,2',
            'min:'.(StripeCheckoutService::MINIMUM_AMOUNT / 100),
            'max:'.(StripeCheckoutService::MAXIMUM_AMOUNT / 100),
        ];
    }
}
