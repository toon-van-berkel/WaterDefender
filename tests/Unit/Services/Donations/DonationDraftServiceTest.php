<?php

use App\Services\Donations\DonationDraftService;

it('distinguishes missing draft values from intentional clears', function (array $draft, array $edited, bool $expected): void {
    expect(DonationDraftService::hasFieldValue($draft, $edited, 'address'))->toBe($expected);
})->with([
    'missing' => [[], [], false],
    'missing even if edited' => [[], ['address'], false],
    'empty' => [['address' => ''], [], false],
    'cleared' => [['address' => ''], ['address'], true],
    'null' => [['address' => null], [], false],
    'value' => [['address' => 'Street'], [], true],
]);
