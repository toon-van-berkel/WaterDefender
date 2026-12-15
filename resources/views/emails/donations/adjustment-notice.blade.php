<x-mail::message>
# {{ $emailSubject }}

{{ $body }}

Original donation: €{{ number_format((float) $donation->amount, 2) }}

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
