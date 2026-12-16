@props([
    'consentModel',
    'amount' => null,
    'label' => null,
    'disclosureLabel' => 'Read the SEPA Direct Debit mandate and terms'
])

<div class="sepa-authorisation">
    <label class="donation-widget__checkbox">
        <input type="checkbox" wire:model.live="{{ $consentModel }}" required />
        <span>{{
            $label ??
                'I authorise WaterDefender to collect €' .
                    number_format($amount, 2) .
                    ' monthly by SEPA Direct Debit.'
        }}</span>
    </label>
    <x-forms.collapsible-section :title="$disclosureLabel" native wire:ignore.self>
        <div class="sepa-authorisation__text">
            <p><strong>SEPA Direct Debit authorisation</strong></p>
            <p>By providing your payment information and confirming, you authorise WaterDefender and Stripe, our payment service provider, to send instructions to your bank to debit your account and your bank to debit your account in accordance with those instructions. You are entitled to a refund from your bank under the <a class="auth-link" href="https://stripe.com/en-nl/legal/sepa-direct-debit" target="_blank" rel="noopener noreferrer">terms and conditions</a> of your agreement with your bank. A refund must be claimed within 8 weeks starting from the date on which your account was debited. Your rights are explained in a statement that you can obtain from your bank. You agree to receive notifications for future debits up to 2 days before they occur.</p>
        </div>
    </x-forms.collapsible-section>
</div>
