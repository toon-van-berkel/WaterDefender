<?php

namespace App\Livewire\Pages\Donate;

use App\Exceptions\DonationCheckoutBlocked;
use App\Livewire\Forms\Donations\BillingDetailsForm;
use App\Livewire\Forms\Donations\DonationAmountForm;
use App\Livewire\Forms\Donations\DonorDetailsForm;
use App\Models\User;
use App\Services\Donations\DonationCheckoutService;
use App\Services\Donations\DonationDraftService;
use App\Services\Donations\DonorProfileService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Exception\ApiErrorException;

#[Layout('layouts.app'), Title('Donate')]
class CreateDonation extends Component
{
    #[Locked]
    public ?string $checkoutIdentity = null;

    public DonationAmountForm $amountForm;

    public DonorDetailsForm $donor;

    public BillingDetailsForm $billing;

    #[Locked]
    public int $step = 1;

    public bool $billingAddressOpen = false;

    public bool $residentialAddressOpen = false;

    public bool $messageOpen = false;

    public bool $saveProfile = false;

    public bool $monthlyConsent = false;

    /** @var list<string> */
    #[Locked]
    public array $draftEdits = [];

    public function mount(): void
    {
        $this->checkoutIdentity = $this->currentCheckoutIdentity();
        $draft = app(DonationDraftService::class)->load();
        $this->draftEdits = $draft['_edited'] ?? [];
        $this->fill(Arr::only($draft, ['billingAddressOpen', 'residentialAddressOpen', 'messageOpen']));

        // Keep existing flat draft keys compatible with the new form objects.
        foreach ([$this->amountForm, $this->donor, $this->billing] as $form) {
            $form->fill(Arr::only($draft, array_keys($form->all())));
        }

        $user = $this->authenticatedUser();
        $this->donor->prefillProfile($user, $draft);
        $this->billing->prefillProfile($user, $draft);

        if (! array_key_exists('billingAddressOpen', $draft)) {
            $this->billingAddressOpen = $this->billing->address !== '' || $this->billing->postalCode !== '' || $this->billing->city !== '';
        }
        if (! array_key_exists('residentialAddressOpen', $draft)) {
            $this->residentialAddressOpen = $this->billing->residentialAddress !== '' || $this->billing->residentialPostalCode !== '' || $this->billing->residentialCity !== '';
        }

        if (! in_array($this->step, [1, 2, 3], true)) {
            $this->step = 1;
        }

        if ($this->step === 3) {
            try {
                $this->validateCheckout();
            } catch (ValidationException) {
                $this->resetValidation();
                $this->step = 1;
            }
        }
    }

    public function hydrate(): void
    {
        abort_unless($this->checkoutIdentity !== null && hash_equals($this->checkoutIdentity, $this->currentCheckoutIdentity()), 403);
    }

    private function currentCheckoutIdentity(): string
    {
        return hash_hmac('sha256', session()->getId().'|'.(auth()->id() ?? 'guest'), (string) config('app.key'));
    }

    public function updated(string $property): void
    {
        $field = match ($property) {
            'donor.donorType' => 'donorType',
            'donor.firstName' => 'firstName',
            'donor.lastName' => 'lastName',
            'donor.country' => 'country',
            'donor.companyName' => 'companyName',
            'billing.address' => 'address',
            'billing.postalCode' => 'postalCode',
            'billing.city' => 'city',
            'billing.residentialAddress' => 'residentialAddress',
            'billing.residentialPostalCode' => 'residentialPostalCode',
            'billing.residentialCity' => 'residentialCity',
            default => null,
        };

        if ($field !== null) {
            $this->draftEdits = array_values(array_unique([...$this->draftEdits, $field]));
        }

        if ($property === 'billing.sameAsResidence' && $this->billing->sameAsResidence) {
            $this->residentialAddressOpen = true;
            $this->draftEdits = [...$this->draftEdits, 'address', 'postalCode', 'city'];
        }

        $this->saveDraft();
    }

    public function render(): View
    {
        return view('pages.donations.create', ['visibleSteps' => [1, 2, 3]]);
    }

    public function nextStep(): void
    {
        $user = $this->authenticatedUser();
        $this->donor->syncIdentity($user);

        if ($this->step === 1) {
            $this->amountForm->validate();
            $this->step = 2;
        } elseif ($this->step === 2) {
            $this->validateDonor();
            $this->billing->validate();

            if ($user !== null && $this->saveProfile) {
                app(DonorProfileService::class)->update(
                    $user,
                    [...$this->donor->snapshot($user), ...$this->billing->snapshot()],
                    $this->profileAddressEdits(),
                );
            }
            $this->saveProfile = false;
            $this->step = 3;
        }

        $this->saveDraft();
    }

    public function previousStep(): void
    {
        $this->monthlyConsent = false;
        $this->step = $this->step === 3 ? 2 : 1;
        $this->saveProfile = false;
        $this->saveDraft();
    }

    public function donate(): ?string
    {
        $this->resetErrorBag('payment');

        abort_unless($this->step === 3, 403);
        $user = $this->authenticatedUser();
        $this->donor->syncIdentity($user);
        $this->validateCheckout();
        $this->validate([
            'monthlyConsent' => $this->amountForm->frequency === 'monthly' ? ['accepted'] : ['boolean'],
        ], [
            'monthlyConsent.accepted' => 'Authorise the monthly direct debit before continuing.',
        ]);

        $rateLimitKey = 'stripe-checkout:'.request()->ip();

        // Limit checkout requests to prevent Stripe API abuse.
        if (RateLimiter::tooManyAttempts($rateLimitKey, 10)) {
            $this->addError('payment', 'Too many attempts. Please try again later.');

            return null;
        }

        RateLimiter::hit($rateLimitKey, 60);

        $this->saveDraft();
        $drafts = app(DonationDraftService::class);

        try {
            $session = app(DonationCheckoutService::class)->start(
                snapshot: [...$this->donor->snapshot($user), ...$this->billing->snapshot()],
                amountInCents: (int) round($this->amountForm->amount * 100),
                createAccount: $user === null && $this->donor->createAccount,
                user: $user,
                frequency: $this->amountForm->frequency,
                monthlyConsent: $this->monthlyConsent,
            );
        } catch (DonationCheckoutBlocked $exception) {
            if ($exception->sessionId !== null) {
                $drafts->allowResult($exception->sessionId);
                $this->redirectRoute('donations.result', ['session_id' => $exception->sessionId]);
            } else {
                $this->addError('payment', $exception->getMessage());
            }

            return null;
        } catch (LockTimeoutException) {
            $this->addError('payment', 'A checkout is already being initialized. Please try again.');

            return null;
        } catch (ApiErrorException $exception) {
            report($exception);
            $this->addError('payment', 'Unable to initialize payment. Please try again.');

            return null;
        }

        $drafts->rememberCheckout($session->id);

        return $session->client_secret;
    }

    protected function validateCheckout(): void
    {
        $this->amountForm->validate();
        $this->validateDonor();
        $this->billing->validate();
    }

    private function validateDonor(): void
    {
        $this->donor->validate();

        if ($this->amountForm->frequency === 'monthly'
            && trim($this->donor->firstName.' '.$this->donor->lastName) === '') {
            throw ValidationException::withMessages([
                'donor.firstName' => 'iDEAL requires a billing name for monthly donations.',
            ]);
        }
    }

    protected function saveDraft(): void
    {
        app(DonationDraftService::class)->save([
            'step' => $this->step,
            'billingAddressOpen' => $this->billingAddressOpen,
            'residentialAddressOpen' => $this->residentialAddressOpen,
            'messageOpen' => $this->messageOpen,
            ...$this->amountForm->all(),
            ...$this->donor->all(),
            ...$this->billing->all(),
        ], $this->draftEdits);
    }

    /** @return list<string> */
    private function profileAddressEdits(): array
    {
        $mapping = [
            'residentialAddress' => 'donor_address',
            'residentialPostalCode' => 'donor_postal_code',
            'residentialCity' => 'donor_place_of_residence',
            'address' => 'billing_address',
            'postalCode' => 'billing_postal_code',
            'city' => 'billing_city',
        ];

        return array_values(array_intersect_key($mapping, array_flip($this->draftEdits)));
    }

    private function authenticatedUser(): ?User
    {
        $user = Auth::guard('web')->user();

        return $user instanceof User ? $user : null;
    }
}
