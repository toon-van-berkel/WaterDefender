<?php

namespace App\Livewire\Pages\Donate;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Donate')]
class CreateDonation extends Component
{
    public int $step = 1;

    public string $frequency = 'one_time';

    public string $donorType = 'personal';

    public string $currency = 'EUR';

    public string $country = '';

    public ?float $amount = null;

    public string $paymentMethod = '';

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $companyName = '';

    public bool $billingAddressOpen = false;

    public string $address = '';

    public string $postalCode = '';

    public string $city = '';

    public bool $messageOpen = false;

    public string $message = '';

    public bool $createAccount = false;

    public function mount(): void
    {
        if (auth()->check()) {
            $name = explode(' ', trim((string) auth()->user()->name), 2);
            $this->firstName = $name[0] ?? '';
            $this->lastName = $name[1] ?? '';
            $this->email = (string) auth()->user()->email;
        }
    }

    public function selectFrequency(string $frequency): void
    {
        if (in_array($frequency, ['one_time', 'monthly'], true)) {
            $this->frequency = $frequency;
        }
    }

    public function selectAmount(int $amount): void
    {
        if (in_array($amount, [10, 25, 50], true)) {
            $this->amount = $amount;
        }
    }

    public function selectPaymentMethod(string $method): void
    {
        if (in_array($method, ['ideal', 'card', 'other'], true)) {
            $this->paymentMethod = $method;
        }
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validateDonation();
            $this->step = auth()->check() ? 3 : 2;

            return;
        } elseif ($this->step === 2 && ! auth()->check()) {
            $this->validateDetails();
            $this->step = 3;

            return;
        }

        $this->step = 3;
    }

    public function previousStep(): void
    {
        $this->step = $this->step === 3 && ! auth()->check() ? 2 : 1;
    }

    public function validateDonation(): void
    {
        $this->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'frequency' => ['required', 'in:one_time,monthly'],
            'currency' => ['required', 'in:EUR'],
        ]);
    }

    public function validateDetails(): void
    {
        $this->validate([
            'firstName' => ['required', 'string', 'max:100'],
            'lastName' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'in:NL'],
            'donorType' => ['required', 'in:personal,business'],
            'companyName' => [$this->donorType === 'business' ? 'required' : 'nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);
    }

    public function donate(): void
    {
        $this->validateDonation();
        if (! auth()->check()) {
            $this->validateDetails();
        }
        $this->validate(['paymentMethod' => ['required', 'in:ideal']]);

        $this->redirectRoute('home');
    }

    public function render(): View
    {
        return view('pages.donations.create');
    }
}
