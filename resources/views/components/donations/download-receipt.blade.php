@props(['donation'])

<x-button variant="alt" :href="route('donations.receipt', $donation)"> Download receipt (PDF) </x-button>
