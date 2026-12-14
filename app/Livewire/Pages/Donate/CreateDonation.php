<?php

namespace App\Livewire\Pages\Donate;

use App\Services\StripeCheckoutService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Exception\ApiErrorException;

#[Layout('layouts.app'), Title('Donate')]
class CreateDonation extends Component
{
    public int $step = 1;

    public ?float $amount = 10;

    public string $frequency = 'one_time';

    public string $currency = 'EUR';

    public string $paymentMethod = '';

    public string $donorType = 'personal';

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $country = '';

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
            $user = auth()->user();
            $name = explode(' ', trim((string) $user->name), 2);

            $this->firstName = $name[0];
            $this->lastName = $name[1] ?? '';
            $this->email = (string) $user->email;
        }

        $this->restoreDraft();
    }

    public function updated(): void
    {
        $this->saveDraft();
    }

    public function render(): View
    {
        return view('pages.donations.create');
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validateDonation();
            $this->step = auth()->check() ? 3 : 2;
        } elseif ($this->step === 2 && ! auth()->check()) {
            $this->validateDetails();
            $this->step = 3;
        } else {
            $this->step = 3;
        }

        $this->saveDraft();
    }

    public function previousStep(): void
    {
        $this->step = $this->step === 3 && ! auth()->check() ? 2 : 1;

        $this->saveDraft();
    }

    public function selectPaymentMethod(string $method): void
    {
        if (in_array($method, ['ideal', 'card', 'other'], true)) {
            $this->paymentMethod = $method;
        }
    }

    public function donate(): ?string
    {
        $this->resetErrorBag('payment');

        $this->validateDonation();

        $user = auth()->user();

        if ($user === null) {
            $this->email = Str::lower(trim($this->email));

            $this->validateDetails();
        }

        $rateLimitKey = 'stripe-checkout:'.request()->ip();

        // Limit Checkout Session creation to prevent Stripe API abuse.
        if (RateLimiter::tooManyAttempts($rateLimitKey, 10)) {
            $this->addError('payment', 'Too many attempts. Please try again later.');

            return null;
        }

        RateLimiter::hit($rateLimitKey, 60);

        $amountInCents = (int) round($this->amount * 100);

        try {
            $session = app(StripeCheckoutService::class)->create(
                email: $user->email ?? $this->email,
                amountInCents: $amountInCents,
                createAccount: $user === null && $this->createAccount,
                user: $user,
            );
        } catch (ApiErrorException $exception) {
            report($exception);

            $this->addError('payment', 'Unable to initialize payment. Please try again.');

            return null;
        }

        return $session->client_secret;
    }

    public function validateDonation(): void
    {
        $this->validate([
            'amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:'.(StripeCheckoutService::MINIMUM_AMOUNT / 100),
                'max:999999.99',
            ],
            'frequency' => ['required', 'in:one_time'],
            'currency' => ['required', 'in:EUR'],
        ]);
    }

    public function validateDetails(): void
    {
        $this->validate([
            'donorType' => ['required', 'in:personal,business'],
            'firstName' => ['required', 'string', 'max:100'],
            'lastName' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'in:NL'],
            'companyName' => [
                $this->donorType === 'business' ? 'required' : 'nullable',
                'string',
                'max:150',
            ],
            'message' => ['nullable', 'string', 'max:500'],
        ]);
    }

    protected function restoreDraft(): void
    {
        $draft = session()->get($this->draftSessionKey());

        if (! is_array($draft)) {
            return;
        }

        foreach (array_keys($this->draftData()) as $property) {
            if (array_key_exists($property, $draft)) {
                $this->{$property} = $draft[$property];
            }
        }

        $this->step = max(1, min($this->step, 3));

        if ($this->step < 3) {
            return;
        }

        try {
            $this->validateDonation();

            if (! auth()->check()) {
                $this->validateDetails();
            }
        } catch (ValidationException) {
            $this->resetValidation();
            $this->step = 1;
        }
    }

    protected function saveDraft(): void
    {
        session()->put($this->draftSessionKey(), $this->draftData());
    }

    protected function draftSessionKey(): string
    {
        return 'donation.draft.'.(auth()->id() ?? 'guest');
    }

    /**
     * @return array<string, bool|float|int|string|null>
     */
    protected function draftData(): array
    {
        return [
            'step' => $this->step,

            'amount' => $this->amount,
            'frequency' => $this->frequency,
            'currency' => $this->currency,
            'paymentMethod' => $this->paymentMethod,

            'donorType' => $this->donorType,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'country' => $this->country,
            'companyName' => $this->companyName,

            'billingAddressOpen' => $this->billingAddressOpen,
            'address' => $this->address,
            'postalCode' => $this->postalCode,
            'city' => $this->city,

            'messageOpen' => $this->messageOpen,
            'message' => $this->message,

            'createAccount' => $this->createAccount,
        ];
    }
}
