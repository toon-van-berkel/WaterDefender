<?php

namespace App\Models;

use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
    'stripe_invoice_payment_id',
    'stripe_invoice_id',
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
    /** @use HasFactory<DonationFactory> */
    use HasFactory, SoftDeletes;

    public function donationTypeLabel(): string
    {
        return match ($this->type) {
            'one_time' => 'One-time',
            'monthly' => 'Monthly',
            default => str((string) $this->type)->replace('_', ' ')->title()->toString() ?: 'Unknown',
        };
    }

    public function paymentMethodLabel(): string
    {
        return match (strtolower((string) $this->payment_method)) {
            'ideal' => 'iDEAL',
            'sepa_debit' => 'SEPA Direct Debit',
            'card' => 'card',
            'paypal' => 'PayPal',
            default => str((string) $this->payment_method)->replace('_', ' ')->title()->toString() ?: 'Unknown',
        };
    }

    public function paymentStatusLabel(): string
    {
        $disputes = $this->adjustments->where('type', 'dispute');

        if ($disputes->isNotEmpty()) {
            $dispute = $disputes->sortByDesc('created_at')->first();

            return match ($dispute->status) {
                'won' => 'Dispute won',
                'lost' => 'Dispute lost',
                default => 'Disputed',
            };
        }

        $refunds = $this->adjustments->where('type', 'refund');
        $refundedAmount = $refunds->where('status', 'succeeded')->sum('amount');

        if ($refundedAmount >= (int) round((float) $this->amount * 100)) {
            return $refundedAmount > 0 ? 'Refunded' : 'Paid';
        }

        if ($refundedAmount > 0) {
            return 'Partially refunded';
        }

        return $refunds->contains(fn (DonationAdjustment $refund): bool => $refund->status === 'pending')
            ? 'Refund pending'
            : 'Paid';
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

    /** @return HasMany<EmailLog, $this> */
    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    /** @return HasMany<DonationAdjustment, $this> */
    public function adjustments(): HasMany
    {
        return $this->hasMany(DonationAdjustment::class);
    }

    protected function casts(): array
    {
        return [
            'confirmation_sent_at' => 'datetime',
            'activation_sent_at' => 'datetime',
        ];
    }
}
