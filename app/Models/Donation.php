<?php

namespace App\Models;

use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'recurring_donation_id',
    'amount',
    'type',
    'payment_method',
    'stripe_checkout_session_id',
    'stripe_payment_intent_id',
    'confirmation_sent_at',
    'activation_sent_at',
])]
class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<RecurringDonation, $this>
     */
    public function recurringDonation(): BelongsTo
    {
        return $this->belongsTo(RecurringDonation::class);
    }

    /**
     * Link to this payment in the Stripe dashboard.
     */
    public function stripeDashboardUrl(): ?string
    {
        if ($this->stripe_payment_intent_id === null) {
            return null;
        }

        $testMode = str_starts_with((string) config('services.stripe.secret'), 'sk_test_');

        return 'https://dashboard.stripe.com/'
            .($testMode ? 'test/' : '')
            .'payments/'.$this->stripe_payment_intent_id;
    }

    protected function casts(): array
    {
        return [
            'confirmation_sent_at' => 'datetime',
            'activation_sent_at' => 'datetime',
        ];
    }
}
