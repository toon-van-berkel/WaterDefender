<?php

use App\Services\Donations\DonationDraftService;
use App\Services\Stripe\StripePaymentService;

it('extracts only string Stripe resource identifiers', function (mixed $resource, ?string $expected): void {
    expect(StripePaymentService::resourceId($resource))->toBe($expected);
})->with([
    'string' => ['pi_123', 'pi_123'],
    'expanded object' => [(object) ['id' => 'pi_123'], 'pi_123'],
    'invalid object ID' => [(object) ['id' => 123], null],
    'object without ID' => [(object) [], null],
    'null' => [null, null],
    'invalid scalar' => [123, null],
    'array' => [['id' => 'pi_123'], null],
]);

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
