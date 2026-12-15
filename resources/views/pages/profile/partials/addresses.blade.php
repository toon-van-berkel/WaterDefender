<section class="profile-page__section" aria-labelledby="additional-information-title">
    <h2 id="additional-information-title">Additional information</h2>
    <dl class="profile-page__details profile-page__details--additional">
        <div>
            <dt>Country</dt>
            <dd>{{ $countryName !== '' ? $countryName : 'Not provided' }}</dd>
        </div>
        <div>
            <dt>Donor type</dt>
            <dd>
                {{
                    $donorType !== ''
                        ? ucfirst($donorType)
                        : 'Not provided'
                }}
            </dd>
        </div>
        <div>
            <dt>Company name</dt>
            <dd>{{ $companyName !== '' ? $companyName : 'Not provided' }}</dd>
        </div>
    </dl>
    <h3>Residential address</h3>
    <dl class="profile-page__details profile-page__details--additional">
        <div>
            <dt>Street address</dt>
            <dd>
                {{
                    $residentialAddress !== ''
                        ? $residentialAddress
                        : 'Not provided'
                }}
            </dd>
        </div>
        <div>
            <dt>Postal code</dt>
            <dd>
                {{
                    $residentialPostalCode !== ''
                        ? $residentialPostalCode
                        : 'Not provided'
                }}
            </dd>
        </div>
        <div>
            <dt>City</dt>
            <dd>
                {{
                    $residentialCity !== ''
                        ? $residentialCity
                        : 'Not provided'
                }}
            </dd>
        </div>
    </dl>
    <h3>Billing address</h3>
    <dl class="profile-page__details profile-page__details--additional">
        <div>
            <dt>Street address</dt>
            <dd>
                {{
                    $billingAddress !== ''
                        ? $billingAddress
                        : 'Not provided'
                }}
            </dd>
        </div>
        <div>
            <dt>Postal code</dt>
            <dd>
                {{
                    $billingPostalCode !== ''
                        ? $billingPostalCode
                        : 'Not provided'
                }}
            </dd>
        </div>
        <div>
            <dt>City</dt>
            <dd>{{ $billingCity !== '' ? $billingCity : 'Not provided' }}</dd>
        </div>
    </dl>
</section>
