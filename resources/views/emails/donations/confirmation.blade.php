<x-mail::message>
# Thank you for your donation!

Hi {{ $donorName ?: 'supporter' }},

Thank you for supporting WaterDefender and helping us protect our waterways.

<x-mail::panel>
**Donation amount:** €{{ number_format((float) $donation->amount, 2) }}

**Donation type:** {{ $donation->donationTypeLabel() }}

**Payment method:** {{ $donation->paymentMethodLabel() }}

**Payment status:** Paid

**Reference:** #{{ $donation->id }}

**Date:** {{ $donation->created_at->format('d-m-Y') }}
</x-mail::panel>

Your contribution helps us work towards cleaner rivers and healthier oceans.

<x-mail::button :url="route('home')">
Visit WaterDefender
</x-mail::button>

Kind regards,<br>
The WaterDefender team
</x-mail::message>
