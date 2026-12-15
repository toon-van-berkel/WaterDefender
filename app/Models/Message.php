<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['chat_uuid', 'user_id', 'sender_name', 'body', 'is_staff'])]
class Message extends Model
{
    /** @return Attribute<string, never> */
    protected function senderName(): Attribute
    {
        return Attribute::make(
            get: fn (string $value): string => $value === 'Guest' ? 'Anonymous' : $value,
        );
    }

    protected function casts(): array
    {
        return [
            'is_staff' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
