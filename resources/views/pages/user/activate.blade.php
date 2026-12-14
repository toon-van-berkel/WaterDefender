<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="referrer" content="no-referrer" />

    <title>Activate account | WaterDefender</title>
</head>
<body>
    <main>
        <h1>Activate your account</h1>

        <p>Choose a password to activate your WaterDefender account.</p>

        {{-- Preserve the signed URL to verify the activation request. --}}
        <form method="POST" action="{{ request()->fullUrl() }}">
            @csrf

            @if ($donation !== null && $donorSnapshot !== null)
                <section aria-labelledby="donor-import-title">
                    <h2 id="donor-import-title">Review donation information</h2>
                    <p>Review the information from your completed donation. You can choose to copy it into your profile.</p>
                    <dl>
                        <div>
                            <dt>Name</dt>
                            <dd>
                                {{
                                    trim(
                                        ($donorSnapshot['donor_first_name'] ?? '') . ' ' . ($donorSnapshot['donor_last_name'] ?? ''),
                                    ) ?:
                                        'Not provided'
                                }}
                            </dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $donorSnapshot['donor_email'] ?: 'Not provided' }}</dd>
                        </div>
                        <div>
                            <dt>Country</dt>
                            <dd>
                                {{
                                    \App\Support\DonationCountries::options()[
                                        $donorSnapshot['donor_country'] ?? ''
                                    ] ??
                                        ($donorSnapshot['donor_country'] ?? 'Not provided')
                                }}
                            </dd>
                        </div>
                        <div>
                            <dt>Donor type</dt>
                            <dd>
                                {{
                                    ucfirst($donorSnapshot['donor_type'] ?? '') ?:
                                        'Not provided'
                                }}
                            </dd>
                        </div>
                        <div>
                            <dt>Company</dt>
                            <dd>{{ $donorSnapshot['donor_company_name'] ?: 'Not provided' }}</dd>
                        </div>
                        <div>
                            <dt>Residential address</dt>
                            <dd>
                                {{
                                    implode(
                                        ', ',
                                        array_filter([
                                            $donorSnapshot['donor_address'],
                                            $donorSnapshot['donor_postal_code'],
                                            $donorSnapshot['donor_place_of_residence'],
                                        ]),
                                    ) ?:
                                        'Not provided'
                                }}
                            </dd>
                        </div>
                        <div>
                            <dt>Billing address</dt>
                            <dd>
                                {{
                                    implode(
                                        ', ',
                                        array_filter([
                                            $donorSnapshot['billing_address'],
                                            $donorSnapshot['billing_postal_code'],
                                            $donorSnapshot['billing_city'],
                                        ]),
                                    ) ?:
                                        'Not provided'
                                }}
                            </dd>
                        </div>
                    </dl>
                    <label>
                        <input type="checkbox" name="import_donor_information" value="1" />
                        Import this information into my profile
                    </label>
                    <input type="hidden" name="donation_id" value="{{ $donation->id }}" />
                    <input type="hidden" name="import_token" value="{{ $importToken }}" />
                </section>
            @endif

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required />

            @error('password')
                <p role="alert">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Confirm password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                required
            />

            <button type="submit">Activate account</button>
        </form>
    </main>
</body>
</html>
