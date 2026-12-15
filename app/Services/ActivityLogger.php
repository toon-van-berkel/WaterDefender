<?php

namespace App\Services;

use App\Models\ActivityLog;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(
        string $event,
        ?int $userId = null,
        ?Model $subject = null,
        ?string $idempotencyKey = null,
        ?DateTimeInterface $createdAt = null,
    ): ActivityLog {
        $attributes = [
            'user_id' => $userId,
            'event' => $event,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'idempotency_key' => $idempotencyKey,
        ];

        if ($createdAt !== null) {
            $attributes['created_at'] = $createdAt;
        }

        if ($idempotencyKey !== null) {
            return ActivityLog::query()->firstOrCreate(['idempotency_key' => $idempotencyKey], $attributes);
        }

        return ActivityLog::query()->create($attributes);
    }
}
