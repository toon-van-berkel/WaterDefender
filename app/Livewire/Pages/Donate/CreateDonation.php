<?php

namespace App\Livewire\Pages\Donate;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Donate')]
class CreateDonation extends Component
{
    public string $frequency = 'one_time';

    public ?int $amount = null;

    public string $paymentMethod = '';

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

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
        if (in_array($method, ['ideal', 'paypal', 'maestro'], true)) {
            $this->paymentMethod = $method;
        }
    }

    public function donate(): void
    {
        $this->validate([
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'country' => 'required|in:NL,BE,DE,FR,GB,ES,US,other',
            'amount' => 'required|numeric|min:1',
            'frequency' => 'required|in:one_time,monthly',
            'paymentMethod' => 'required|in:ideal,paypal,maestro',
        ]);

        $this->redirectRoute('home');
    }

    public array $countries = [];
    public int $countryId = 0;
    public string $currency = '';

    public function mount(): void
    {
        $json = file_get_contents(
            public_path('../public/json/countries.json')
        );
        $this->countries = json_decode($json, true);
    }


    public function updatedCountryId($value): void
    {
        $this->currency = '';

        $selectedCountry = collect($this->countries)
            ->firstWhere('id', $value);


        $this->currency = $selectedCountry['currency'] ?? '';
        // dd($this->currency);
    }

    public function render(): View
    {

        return view('pages.donations.create', [
            'currency' => $this->currency,
            'countries' => $this->countries,
        ]);
    }
}
