<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Models\User;
use App\Services\Donations\DonationCheckoutService;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;
use Stripe\Checkout\Session as StripeSession;

it('requires monthly direct debit authorisation before starting checkout', function (): void {
    $user = User::factory()->create(['first_name' => 'Test', 'last_name' => 'Donor']);
    $checkout = $this->mock(DonationCheckoutService::class);
    $checkout->shouldNotReceive('start');

    Livewire::actingAs($user)->test(CreateDonation::class)
        ->set('amountForm.frequency', 'monthly')
        ->call('nextStep')
        ->call('nextStep')
        ->assertSet('step', 3)
        ->assertSet('monthlyConsent', false)
        ->assertSee('SEPA Direct Debit authorisation')
        ->assertSee('Read the SEPA Direct Debit mandate and terms')
        ->assertSeeHtml('<details class="collapsible-section" wire:ignore.self="">')
        ->assertSeeHtml('wire:model.live="monthlyConsent"')
        ->call('donate')
        ->assertHasErrors(['monthlyConsent' => 'accepted']);
});

it('rejects monthly checkout without authorisation at the service boundary', function (): void {
    expect(fn () => app(DonationCheckoutService::class)->start(
        ['donor_email' => 'donor@example.com'],
        1000,
        false,
        null,
        'monthly',
    ))->toThrow(InvalidArgumentException::class, 'Monthly direct debit authorisation is required.');
});

it('prefills an authenticated profile and always presents the donor review step', function () {
    $user = User::factory()->create(['name' => 'Original Donor']);
    $user->forceFill(['first_name' => 'Original', 'last_name' => 'Donor'])->save();
    $this->actingAs($user);

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.firstName', 'Original')
        ->assertSet('donor.lastName', 'Donor')
        ->assertSet('donor.email', $user->email)
        ->call('nextStep')
        ->assertSet('step', 2)
        ->set('donor.firstName', 'Corrected')
        ->set('donor.email', 'other@example.com')
        ->set('billing.address', 'Example street 10')
        ->set('billing.postalCode', '1234AB')
        ->set('billing.city', 'Rotterdam')
        ->set('billing.donationMessage', 'Thank you')
        ->call('nextStep')
        ->assertHasNoErrors()
        ->assertSet('step', 3)
        ->assertSet('donor.firstName', 'Corrected')
        ->assertSet('donor.email', $user->email)
        ->call('previousStep')
        ->assertSet('step', 2);

    expect($user->refresh()->name)->toBe('Original Donor');
    expect(Session::get('donation.draft.'.$user->id.'.city'))->toBe('Rotterdam');
    expect(Session::get('donation.draft.'.$user->id.'.donationMessage'))->toBe('Thank you');

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.firstName', 'Corrected')
        ->assertSet('step', 1);
});

it('updates only the current authenticated profile name when explicitly requested', function () {
    $user = User::factory()->create(['name' => 'Original Donor']);
    $this->actingAs($user);
    $email = $user->email;

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.firstName', 'Updated')
        ->set('donor.lastName', 'Donor')
        ->set('donor.email', 'other@example.com')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors()
        ->assertSet('step', 3)
        ->assertSet('saveProfile', false);

    $user->refresh();
    expect($user->name)->toBe('Updated Donor');
    expect($user->getAttribute('first_name'))->toBe('Updated');
    expect($user->getAttribute('last_name'))->toBe('Donor');
    expect($user->email)->toBe($email);
});

it('does not update a registered account when a guest submits the same email', function () {
    $user = User::factory()->create(['name' => 'Original Donor']);

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.firstName', 'Other')
        ->set('donor.lastName', 'Person')
        ->set('donor.email', $user->email)
        ->set('donor.country', 'NL')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors()
        ->assertSet('step', 3);

    expect($user->refresh()->name)->toBe('Original Donor');
});

it('requires both donor names', function (bool $authenticated, string $frequency): void {
    $user = User::factory()->create(['first_name' => null, 'last_name' => null, 'name' => '']);
    if ($authenticated) {
        $this->actingAs($user);
    }

    Livewire::test(CreateDonation::class)
        ->set('amountForm.frequency', $frequency)
        ->call('nextStep')
        ->set('donor.firstName', '')
        ->set('donor.lastName', '   ')
        ->set('donor.email', $user->email)
        ->set('donor.country', 'NL')
        ->call('nextStep')
        ->assertHasErrors(['donor.firstName', 'donor.lastName'])
        ->assertSet('step', 2);
})->with([true, false])->with(['one_time', 'monthly']);

it('starts checkout with names for all donor types and frequencies', function (bool $authenticated, string $frequency, string $type): void {
    $user = User::factory()->create();
    if ($authenticated) {
        $this->actingAs($user);
    }
    $this->mock(DonationCheckoutService::class)->shouldReceive('start')->once()->withArgs(
        fn (array $snapshot) => $snapshot['donor_first_name'] === 'María'
            && $snapshot['donor_last_name'] === 'O’Connor'
            && ! array_key_exists('billing_name', $snapshot)
    )->andReturn(StripeSession::constructFrom(['id' => 'cs_names', 'client_secret' => 'secret']));

    Livewire::test(CreateDonation::class)
        ->set('amountForm.frequency', $frequency)->call('nextStep')
        ->set('donor.donorType', $type)->set('donor.companyName', 'Ocean Ltd')
        ->set('donor.firstName', 'María')->set('donor.lastName', 'O’Connor')
        ->set('donor.email', $user->email)->set('donor.country', 'NL')
        ->call('nextStep')->assertSet('step', 3)
        ->set('monthlyConsent', $frequency === 'monthly')
        ->call('donate')->assertHasNoErrors();
})->with([true, false])->with(['one_time', 'monthly'])->with(['personal', 'business']);

it('presents the payment sections in order', function (bool $authenticated, string $frequency): void {
    $user = User::factory()->create(['first_name' => 'Test', 'last_name' => 'Donor']);

    if ($authenticated) {
        $this->actingAs($user);
    }

    $page = Livewire::test(CreateDonation::class)
        ->set('amountForm.frequency', $frequency)
        ->call('nextStep')
        ->set('donor.firstName', 'Test')
        ->set('donor.lastName', 'Donor')
        ->set('donor.email', $user->email)
        ->set('donor.country', 'NL')
        ->call('nextStep')
        ->assertSet('step', 3)
        ->assertSeeInOrder([
            'Overview and payment',
            'Donation',
            $authenticated ? 'Using your existing account information.' : 'Continuing as a guest.',
            'Payment method',
        ])
        ->assertDontSee(' EUR ·');

    if ($frequency === 'monthly') {
        $page->assertSeeInOrder([
            'Payment method',
            'Monthly donations recur until cancelled.',
            'I authorise WaterDefender',
            'Read the SEPA Direct Debit mandate and terms',
            'Donation Terms',
            'Continue with iDEAL',
        ]);
    } else {
        $page->assertDontSee('Read the SEPA Direct Debit mandate and terms')
            ->assertDontSee('Monthly donations recur until cancelled.');
    }
})->with([
    'guest one-time' => [false, 'one_time'],
    'guest monthly' => [false, 'monthly'],
    'account one-time' => [true, 'one_time'],
    'account monthly' => [true, 'monthly'],
]);
