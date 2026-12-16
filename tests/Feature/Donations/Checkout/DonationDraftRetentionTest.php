<?php

use App\Services\Donations\DonationDraftService;

it('expires donor draft information after thirty minutes of inactivity', function () {
    $drafts = app(DonationDraftService::class);
    $drafts->save(['email' => 'donor@example.com', 'firstName' => 'Donor']);

    $this->travel(31)->minutes();

    expect($drafts->load())->toBe([]);
    expect(session()->has('donation.draft.guest'))->toBeFalse();
});

it('encrypts session data at rest', function () {
    expect(config('session.encrypt'))->toBeTrue();
});
