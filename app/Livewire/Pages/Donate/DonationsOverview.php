<?php

namespace App\Livewire\Pages\Donate;

use App\Exceptions\DonationCheckoutBlocked;
use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Livewire\Forms\Donations\DonationAmountForm;
use App\Models\Donation;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\DonationReceiptService;
use App\Services\Donations\DonationCheckoutService;
use App\Services\Donations\DonationDraftService;
use App\Services\StripeRecurringDonationService;
use App\Support\PersonalNames;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Exception\ApiErrorException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

#[Layout('layouts.dashboard'), Title('My Donations')]
class DonationsOverview extends Component
{
    use ProtectsAuthenticatedState;

    public bool $showHistorical = false;

    public bool $pauseAutomaticUpdates = false;

    #[Locked]
    public ?int $changingDonation = null;

    #[Locked]
    public ?int $stoppingDonation = null;

    #[Locked]
    public ?int $pausingDonation = null;

    #[Locked]
    public ?int $retryingDonation = null;

    public bool $retryConsent = false;

    public bool $paymentDetailsConsent = false;

    public string $paymentFirstName = '';

    public string $paymentLastName = '';

    /** @var array<int, string> */
    public array $amountChanges = [];

    public ?string $donationActionError = null;

    #[Locked]
    public ?int $paymentDetailsFor = null;

    #[Locked]
    public ?string $paymentSetupSessionId = null;

    public ?string $paymentDetailsMessage = null;

    public function mount(?int $retryDonation = null): void
    {

        if ($retryDonation !== null) {
            $donation = $this->manageableDonation($retryDonation, 'retry');
            $this->retryingDonation = $retryDonation;
            $snapshot = $donation->pendingCheckout->snapshot;
            $this->paymentFirstName = (string) ($snapshot['donor_first_name'] ?? $this->authenticatedDonor()->first_name ?? '');
            $this->paymentLastName = (string) ($snapshot['donor_last_name'] ?? $this->authenticatedDonor()->last_name ?? '');
        }

        $sessionId = request()->query('payment_setup');
        if (is_string($sessionId) && str_starts_with($sessionId, 'cs_')) {
            try {
                $complete = app(StripeRecurringDonationService::class)->completePaymentDetailsSetup($sessionId, $this->authenticatedDonor());
                session()->flash('payment_details_message', $complete
                    ? 'Your payment details have been updated.'
                    : 'Your payment details could not be verified. Please try again.');
            } catch (HttpExceptionInterface|ModelNotFoundException $exception) {
                throw $exception;
            } catch (Throwable $exception) {
                report($exception);
                session()->flash('payment_details_message', 'Your payment details could not be verified. Please try again.');
            }

            $this->redirectRoute('dashboard.donations');

            return;
        }

        $this->paymentDetailsMessage = session('payment_details_message');
    }

    /** @return array<int, array{id: int, date: string, amount: float|string, type: string}> */
    private function ownDonations(): array
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            abort(403);
        }

        return $user->donations()
            ->latest('created_at')
            ->get()
            ->map(fn (Donation $donation) => [
                'id' => $donation->id,
                'date' => $donation->created_at->format('Y-m-d'),
                'amount' => $donation->amount,
                'type' => $donation->type,
                'hasReceipt' => app(DonationReceiptService::class)->canGenerate($donation),
            ])
            ->toArray();
    }

    public function changeDonation(int $id): void
    {
        $donation = $this->manageableDonation($id, 'change');
        $this->amountChanges = [$id => (string) $donation->amount];
        $this->changingDonation = $id;
        $this->stoppingDonation = null;
        $this->pausingDonation = null;
        $this->donationActionError = null;
    }

    public function closeChange(): void
    {
        $this->changingDonation = null;
        $this->resetValidation();
    }

    public function stopDonation(int $id): void
    {
        $this->manageableDonation($id, 'stop');
        $this->stoppingDonation = $id;
        $this->changingDonation = null;
        $this->pausingDonation = null;
        $this->donationActionError = null;
    }

    public function closeStop(): void
    {
        $this->stoppingDonation = null;
    }

    public function requestPause(int $id): void
    {
        $this->manageableDonation($id, 'pause');
        $this->pausingDonation = $id;
        $this->stoppingDonation = null;
        $this->changingDonation = null;
        $this->donationActionError = null;
    }

    public function closePause(): void
    {
        $this->pausingDonation = null;
    }

    public function retryDonation(int $id): void
    {
        $this->manageableDonation($id, 'retry');
        $this->redirectRoute('dashboard.donations.retry', ['retryDonation' => $id], navigate: true);
    }

    /** @return array{clientSecret: string, name: string, email: string, country: string}|null */
    public function donate(DonationCheckoutService $checkout, DonationDraftService $drafts): ?array
    {
        abort_if($this->retryingDonation === null, 404);
        $donation = $this->manageableDonation($this->retryingDonation, 'retry');

        if ($this->retryConsent) {
            $this->validate(['paymentFirstName' => PersonalNames::rules(), 'paymentLastName' => PersonalNames::rules()]);
        }

        try {
            if (! $this->retryConsent) {
                throw new DonationCheckoutBlocked('Authorise the monthly direct debit before retrying.');
            }

            $user = $this->authenticatedDonor();
            $session = $checkout->resumeMonthly($donation, $user, $this->retryConsent);
            $drafts->allowResult($session->id);
            $snapshot = $donation->pendingCheckout->snapshot;

            return [
                'clientSecret' => $session->client_secret,
                'name' => PersonalNames::fullName($this->paymentFirstName, $this->paymentLastName),
                'email' => $snapshot['donor_email'] ?? $user->email,
                'country' => $snapshot['donor_country'] ?? 'NL',
            ];
        } catch (DonationCheckoutBlocked $exception) {
            $this->donationActionError = $exception->getMessage();
        } catch (Throwable $exception) {
            report($exception);
            $this->donationActionError = 'Unable to resume payment. Please try again or contact support.';
        }

        return null;
    }

    public function closeDonationRetry(): void
    {
        $this->redirectRoute('dashboard.donations', navigate: true);
    }

    public function saveAmount(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->manageableDonation($id, 'change');
        $field = 'amountChanges.'.$id;
        $validated = $this->validate([
            $field => DonationAmountForm::amountRules(),
        ]);

        if ($this->performDonationAction(fn (User $user) => $subscriptions->updateAmount($user, $id, (int) round((float) $validated['amountChanges'][$id] * 100)))) {
            $this->closeChange();
        }
    }

    public function pauseDonation(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->manageableDonation($id, 'pause');
        if ($this->performDonationAction(fn (User $user) => $subscriptions->pause($user, $id))) {
            $this->closeStop();
            $this->closePause();
        }
    }

    public function resumeDonation(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->manageableDonation($id, 'resume');
        $this->performDonationAction(fn (User $user) => $subscriptions->resume($user, $id));
    }

    public function cancelDonation(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->manageableDonation($id, 'stop');
        if ($this->performDonationAction(fn (User $user) => $subscriptions->cancel($user, $id))) {
            $this->closeStop();
        }
    }

    public function updatePaymentDetails(int $id): void
    {
        $this->manageableDonation($id, 'change');
        $this->donationActionError = null;
        $this->paymentDetailsMessage = null;
        $this->paymentDetailsFor = $id;
        $this->paymentDetailsConsent = false;
        $this->paymentFirstName = (string) $this->authenticatedDonor()->first_name;
        $this->paymentLastName = (string) $this->authenticatedDonor()->last_name;
    }

    /** @return array{clientSecret: string, name: string, email: string, country: string|null}|null */
    public function startPaymentDetails(StripeRecurringDonationService $subscriptions): ?array
    {
        abort_if($this->paymentDetailsFor === null, 404);
        $this->validate([
            'paymentDetailsConsent' => ['accepted'],
            'paymentFirstName' => PersonalNames::rules(),
            'paymentLastName' => PersonalNames::rules(),
        ]);

        try {
            $user = $this->authenticatedDonor();
            $session = $subscriptions->createPaymentDetailsSetup($user, $this->paymentDetailsFor);
            $this->paymentSetupSessionId = $session->id;

            return [
                'clientSecret' => $session->client_secret,
                'name' => PersonalNames::fullName($this->paymentFirstName, $this->paymentLastName),
                'email' => $user->email,
                'country' => $user->country ? strtoupper($user->country) : null,
            ];
        } catch (HttpExceptionInterface|ModelNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $this->donationActionError = 'Unable to open payment details. Please try again or contact support.';

            return null;
        }
    }

    public function closePaymentDetails(StripeRecurringDonationService $subscriptions): void
    {
        try {
            if ($this->paymentDetailsFor !== null && $this->paymentSetupSessionId !== null) {
                $subscriptions->cancelPaymentDetailsSetup($this->authenticatedDonor(), $this->paymentDetailsFor, $this->paymentSetupSessionId);
            }
        } catch (HttpExceptionInterface|ModelNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $this->donationActionError = 'Unable to close payment setup. Please try again.';

            return;
        }

        $this->paymentDetailsFor = null;
        $this->paymentSetupSessionId = null;
        $this->paymentDetailsConsent = false;
        $this->donationActionError = null;
    }

    public function finishPaymentDetails(StripeRecurringDonationService $subscriptions): void
    {
        abort_if($this->paymentSetupSessionId === null, 404);
        try {
            $complete = $subscriptions->completePaymentDetailsSetup($this->paymentSetupSessionId, $this->authenticatedDonor());
        } catch (HttpExceptionInterface|ModelNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $complete = false;
        }
        $this->paymentDetailsMessage = $complete
            ? 'Your payment details have been updated.'
            : 'Your payment details are being verified. Please check again shortly.';
        $this->paymentDetailsFor = null;
        $this->paymentSetupSessionId = null;
        $this->paymentDetailsConsent = false;
    }

    private function authenticatedDonor(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function manageableDonation(int $id, string $action): RecurringDonation
    {
        $donation = $this->authenticatedDonor()->recurringDonations()->findOrFail($id);
        abort_unless(in_array($action, $donation->managementActions(), true), 404);

        return $donation;
    }

    /** @param callable(User): void $action */
    private function performDonationAction(callable $action): bool
    {
        $this->donationActionError = null;

        try {
            $action($this->authenticatedDonor());

            return true;
        } catch (ApiErrorException $exception) {
            report($exception);
            $this->donationActionError = 'Unable to update your monthly donation. Please try again or contact support.';
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (ModelNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $this->donationActionError = 'Your latest donation status is shown. If it has not changed, please try again.';
        }

        return false;
    }

    public function render(): View
    {
        $subscriptions = $this->authenticatedDonor()->recurringDonations()
            ->with('pendingCheckout')->latest('id')->get()->sortBy(fn (RecurringDonation $donation) => $donation->statusPriority());
        $active = $subscriptions->filter(fn (RecurringDonation $donation) => $donation->managementStatus() === 'active');

        return view('pages.donations.show', [
            'donations' => $this->ownDonations(),
            'subscriptions' => $subscriptions,
            'activeCount' => $active->count(),
            'monthlyAmount' => $active->sum(fn (RecurringDonation $donation) => (int) round((float) $donation->amount * 100)) / 100,
            'historicalCount' => $subscriptions->filter(fn (RecurringDonation $donation) => $donation->isHistorical())->count(),
        ]);
    }
}
