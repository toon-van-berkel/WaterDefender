@php
    $user = auth()->user();
    $firstName = trim((string) $user->first_name)
        ?: \Illuminate\Support\Str::before(trim((string) $user->name), ' ');
@endphp

<div class="dashboard-page">
    <header class="dashboard-page__header">
        <h1>Welcome back, {{ $firstName ?: 'friend' }}, glad to sea you again!</h1>
    </header>

    <x-playground :donated-amount="$donationAmount" />
</div>
