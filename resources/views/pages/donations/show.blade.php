<div class="min-h-screen bg-white px-6 pt-24 pb-12 text-[#003755] sm:px-12 lg:px-[12%]">
    <section class="w-full max-w-4xl">
        <x-donations.donation-header />

        <x-donations.active-donation :monthly-amount="$monthlyAmount" />

        <x-donations.donation-history :donations="$donations" />
    </section>
</div>
