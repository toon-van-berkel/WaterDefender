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
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:'.(StripeCheckoutService::MINIMUM_AMOUNT / 100), 'max:999999.99'],
            // Recurring donations remain disabled until Stripe subscriptions are supported.
            'frequency' => ['required', 'in:one_time'],
            'currency' => ['required', 'in:EUR'],
        ];
    }
}
