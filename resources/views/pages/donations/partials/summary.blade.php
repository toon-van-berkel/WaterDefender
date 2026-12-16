<dl class="donation-widget__summary">
    <div>
        <dt>Donation</dt>
        <dd>
            €{{ number_format((float) $amountForm->amount, 2) }} · {{ $amountForm->frequency === 'monthly' ? 'Monthly' : 'One-time' }}
        </dd>
    </div>
    <div>
        <dt>Donor</dt>
        <dd>
            {{
                trim($donor->firstName . ' ' . $donor->lastName) ?:
                    'Guest'
            }}
        </dd>
    </div>
    @if ($donor->donorType === 'business' && $donor->companyName)
        <div>
            <dt>Company</dt>
            <dd>{{ $donor->companyName }}</dd>
        </div>
    @endif
    <div>
        <dt>Country</dt>
        <dd>
            {{
                \App\Support\DonationCountries::options()[$donor->country] ??
                    $donor->country
            }}
        </dd>
    </div>
    @php($addressSnapshot = $billing->snapshot())
    @if ($addressSnapshot['donor_address'] ||
        $addressSnapshot['donor_postal_code'] ||
        $addressSnapshot['donor_place_of_residence'])
        <div>
            <dt>Residential address</dt>
            <dd>
                {{ $addressSnapshot['donor_address'] }}, {{ $addressSnapshot['donor_postal_code'] }} {{ $addressSnapshot['donor_place_of_residence'] }}
            </dd>
        </div>
    @endif
    @if ($addressSnapshot['billing_address'] || $addressSnapshot['billing_postal_code'] || $addressSnapshot['billing_city'])
        <div>
            <dt>Billing address</dt>
            <dd>
                {{ $addressSnapshot['billing_address'] }}, {{ $addressSnapshot['billing_postal_code'] }} {{ $addressSnapshot['billing_city'] }}
            </dd>
        </div>
    @endif
</dl>

@if ($billing->donationMessage)
    <section class="donation-widget__donor-message" aria-labelledby="donor-message-title">
        <h3 id="donor-message-title">Message</h3>
        <p>{{ $billing->donationMessage }}</p>
    </section>
@endif
