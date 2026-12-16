<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $paused_at
 * @property Carbon|null $last_resumed_at
 * @property Carbon|null $canceled_at
 */
#[Fillable([
    'user_id',
    'amount',
    'status',
    'stripe_customer_id',
    'stripe_subscription_id',
    'stripe_checkout_session_id',
    'paused_at',
    'last_resumed_at',
    'last_failed_invoice_id',
    'canceled_at',
])]
class RecurringDonation extends Model
{
    use SoftDeletes;

    public function managementStatus(): string
    {
        if ($this->isHistorical()) {
            return $this->status === 'canceled' ? 'canceled' : 'expired';
        }

        return $this->status === 'active' && $this->paused_at !== null ? 'paused' : $this->status;
    }

    public function isHistorical(): bool
    {
        return in_array($this->status, ['canceled', 'incomplete_expired', 'expired'], true);
    }

    public function statusPriority(): int
    {
        return match ($this->managementStatus()) {
            'active' => 0,
            'paused' => 1,
            default => $this->isHistorical() ? 3 : 2,
        };
    }

    /** @return list<string> */
    public function managementActions(): array
    {
        if ($this->managementStatus() === 'incomplete') {
            return $this->pendingCheckout?->status === 'pending'
                && $this->pendingCheckout->checkout_scope !== null ? ['retry'] : [];
        }

        if ($this->stripe_subscription_id === null || $this->isHistorical()) {
            return [];
        }

        return match ($this->managementStatus()) {
            'active' => ['change', 'pause', 'stop'],
            'paused' => ['change', 'resume', 'stop'],
            default => ['change', 'stop'],
        };
    }

    /** @return HasOne<PendingCheckout, $this> */
    public function pendingCheckout(): HasOne
    {
        return $this->hasOne(PendingCheckout::class)->latestOfMany();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Donation, $this>
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** @return HasMany<EmailLog, $this> */
    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paused_at' => 'datetime',
            'last_resumed_at' => 'datetime',
            'canceled_at' => 'datetime',
        ];
    }
}
