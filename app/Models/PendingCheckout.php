<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int|null $user_id
 * @property int $amount_in_cents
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
    'currency',
    'create_account',
    'status',
    'checkout_scope',
    'snapshot',
    'stripe_checkout_session_id',
    'completed_at',
    'snapshot_purged_at',
])]
#[Hidden(['snapshot', 'checkout_scope'])]
class PendingCheckout extends Model
{
    use HasUuids;

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'amount_in_cents' => 'integer',
            'create_account' => 'boolean',
            'snapshot' => 'encrypted:array',
            'completed_at' => 'datetime',
            'snapshot_purged_at' => 'datetime',
        ];
    }
}
