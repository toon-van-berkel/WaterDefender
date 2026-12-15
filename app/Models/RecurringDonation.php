<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
