<x-mail::message>
# {{ $emailSubject }}

{{ $body }}

Monthly donation amount: €{{ number_format((float) $recurringDonation->amount, 2) }}.

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
