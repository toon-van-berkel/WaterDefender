<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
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
    'donor_first_name',
    'donor_last_name',
    'donor_email',
    'donor_place_of_residence',
    'donor_address',
    'donor_postal_code',
    'donor_country',
    'donor_type',
    'donor_company_name',
    'billing_address',
    'billing_postal_code',
    'billing_city',
    'message',
])]
class Donation extends Model
{
    use SoftDeletes;

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'ideal' => 'iDEAL',
            default => ucfirst($this->payment_method ?? 'unknown'),
        };
    }

    /** @return MorphMany<ActivityLog, $this> */
    public function activities(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<RecurringDonation, $this> */
    public function recurringDonation(): BelongsTo
    {
        return $this->belongsTo(RecurringDonation::class);
    }

    protected function casts(): array
    {
        return [
            'confirmation_sent_at' => 'datetime',
            'activation_sent_at' => 'datetime',
        ];
    }
}
