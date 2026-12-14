<dl class="donation-widget__summary">
    <div>
        <dt>Donation</dt>
        <dd>
            €{{ number_format((float) $amount, 2) }} {{ $currency }} · {{ $frequency === 'monthly' ? 'Monthly' : 'One-time' }}
        </dd>
    </div>
    <div>
        <dt>Donor</dt>
        <dd>{{ $firstName }} {{ $lastName }}</dd>
    </div>
    @if ($companyName)
        <div>
            <dt>Company</dt>
            <dd>{{ $companyName }}</dd>
        </div>
    @endif
    @if ($address || $postalCode || $city)
        <div>
            <dt>Billing address</dt>
            <dd>{{ $address }}, {{ $postalCode }} {{ $city }}</dd>
        </div>
    @endif
    @if ($donationMessage)
        <div>
            <dt>Message</dt>
            <dd>{{ $donationMessage }}</dd>
        </div>
    @endif
</dl>
