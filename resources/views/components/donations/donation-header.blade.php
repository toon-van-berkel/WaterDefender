<header class="donation-management__header">
    <div>
        <h1>My donations</h1>
        <p>Manage your monthly donations and review your donation history.</p>
    </div>
    <x-button :href="route('donations.create')" wire:navigate>Make a donation</x-button>
</header>
