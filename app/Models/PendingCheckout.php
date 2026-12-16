<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Stripe\Checkout\Session;

/**
 * @property string $id
 * @property int|null $user_id
 * @property int $amount_in_cents
 * @property string $frequency
 * @property int|null $recurring_donation_id
 * @property string $currency
 * @property string|null $checkout_scope
 * @property string $status
 * @property bool $create_account
 * @property array<string, string|null> $snapshot
 * @property string|null $stripe_checkout_session_id
 * @property Carbon|null $completed_at
 * @property Carbon|null $snapshot_purged_at
 */
#[Fillable([
    'user_id',
    'amount_in_cents',
    'frequency',
    'recurring_donation_id',
    'currency',
    'create_account',
    'status',
    'checkout_scope',
    'snapshot',
    'stripe_checkout_session_id',
    'completed_at',
    'snapshot_purged_at',
    'monthly_consented_at',
    'monthly_consent_version',
])]
#[Hidden(['snapshot', 'checkout_scope'])]
class PendingCheckout extends Model
{
    use HasUuids;

    public function matchesSession(Session $session): bool
    {
        $metadata = $session->metadata?->toArray() ?? [];

        return $this->stripe_checkout_session_id === $session->id
            && ($metadata['flow'] ?? null) === 'waterdefender_donation_v1'
            && ($metadata['pending_checkout_id'] ?? null) === $this->id
            && $session->mode === ($this->frequency === 'monthly' ? 'subscription' : 'payment')
            && $session->amount_total === $this->amount_in_cents
            && strtoupper((string) $session->currency) === $this->currency;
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
            'amount_in_cents' => 'integer',
            'create_account' => 'boolean',
            'snapshot' => 'encrypted:array',
            'completed_at' => 'datetime',
            'snapshot_purged_at' => 'datetime',
            'monthly_consented_at' => 'datetime',
        ];
    }
}
