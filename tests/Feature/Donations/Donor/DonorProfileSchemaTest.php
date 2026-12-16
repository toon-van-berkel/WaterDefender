<?php

use Illuminate\Support\Facades\Schema;

it('keeps fresh user and donation schemas aligned without a duplicate residential city', function () {
    foreach ([
        'first_name', 'last_name', 'place_of_residence', 'country', 'donor_type', 'company_name',
        'residential_address', 'residential_postal_code', 'billing_address', 'billing_postal_code', 'billing_city',
    ] as $column) {
        expect(Schema::hasColumn('users', $column))->toBeTrue();
    }

    expect(Schema::hasColumn('users', 'residential_city'))->toBeFalse();
    expect(Schema::hasColumn('donations', 'donor_company_name'))->toBeTrue();
});
