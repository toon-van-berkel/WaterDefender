<?php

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
