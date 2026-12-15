<?php

namespace App\Livewire\Pages\Donate;

use App\Livewire\Forms\Donations\DonationAmountForm;
use App\Models\Donation;
use App\Models\User;
use App\Services\StripeRecurringDonationService;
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
    public float $monthlyAmount = 0;

    /** @var array<int, array{id: int, amount: string, status: string, paused: bool, canceled: bool, manageable: bool}> */
    public array $recurringDonations = [];

    /** @var array<int, string> */
    public array $amountChanges = [];

    public ?string $donationActionError = null;

    #[Locked]
    public ?int $paymentDetailsFor = null;

    #[Locked]
    public ?string $paymentSetupSessionId = null;

    public ?string $paymentDetailsMessage = null;

    /**
     * @var array<int, array{
     *     id: int,
     *     date: string,
     *     amount: float|string,
     *     type: string
     * }>
     */
    public array $donations = [];

    public function mount(): void
    {
        $this->loadDonations();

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

    public function loadDonations(): void
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            abort(403);
        }

        $recurring = $user->recurringDonations()->latest('id')->get();
        $this->recurringDonations = $recurring->map(fn ($donation) => [
            'id' => $donation->id,
            'amount' => (string) $donation->amount,
            'status' => $donation->status,
            'paused' => $donation->paused_at !== null,
            'canceled' => in_array($donation->status, ['canceled', 'incomplete_expired'], true),
            'manageable' => $donation->stripe_subscription_id !== null && ! in_array($donation->status, ['canceled', 'incomplete_expired'], true),
        ])->all();
        $this->amountChanges = $recurring->mapWithKeys(fn ($donation) => [$donation->id => (string) $donation->amount])->all();
        $this->monthlyAmount = (float) $recurring
            ->where('status', 'active')
            ->whereNull('paused_at')
            ->sum('amount');

        $this->donations = $user->donations()
            ->latest('created_at')
            ->get()
            ->map(fn (Donation $donation) => [
                'id' => $donation->id,
                'date' => $donation->created_at->format('Y-m-d'),
                'amount' => $donation->amount,
                'type' => $donation->type,
            ])
            ->toArray();
    }

    public function saveAmount(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $field = 'amountChanges.'.$id;
        $validated = $this->validate([
            $field => DonationAmountForm::amountRules(),
        ]);

        $this->performDonationAction(fn (User $user) => $subscriptions->updateAmount($user, $id, (int) round((float) $validated['amountChanges'][$id] * 100)));
    }

    public function pauseDonation(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->performDonationAction(fn (User $user) => $subscriptions->pause($user, $id));
    }

    public function resumeDonation(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->performDonationAction(fn (User $user) => $subscriptions->resume($user, $id));
    }

    public function cancelDonation(int $id, StripeRecurringDonationService $subscriptions): void
    {
        $this->performDonationAction(fn (User $user) => $subscriptions->cancel($user, $id));
    }

    public function updatePaymentDetails(int $id): void
    {
        $recurring = $this->authenticatedDonor()->recurringDonations()->findOrFail($id);
        abort_unless($recurring->stripe_subscription_id !== null && ! in_array($recurring->status, ['canceled', 'incomplete_expired'], true), 404);
        $this->donationActionError = null;
        $this->paymentDetailsMessage = null;
        $this->paymentDetailsFor = $id;
    }

    public function startPaymentDetails(StripeRecurringDonationService $subscriptions): ?string
    {
        abort_if($this->paymentDetailsFor === null, 404);

        try {
            $session = $subscriptions->createPaymentDetailsSetup($this->authenticatedDonor(), $this->paymentDetailsFor);
            $this->paymentSetupSessionId = $session->id;

            return $session->client_secret;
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
    }

    private function authenticatedDonor(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function reloadDonations(): void
    {
        $this->loadDonations();
    }

    /** @param callable(User): void $action */
    private function performDonationAction(callable $action): void
    {
        $this->donationActionError = null;

        try {
            $action($this->authenticatedDonor());
            $this->reloadDonations();
        } catch (ApiErrorException $exception) {
            report($exception);
            $this->donationActionError = 'Unable to update your monthly donation. Please try again or contact support.';
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (ModelNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $this->reloadDonations();
            $this->donationActionError = 'Your latest donation status is shown. If it has not changed, please try again.';
        }
    }

    public function render(): View
    {
        return view('pages.donations.show');
    }
}
