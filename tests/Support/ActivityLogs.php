<?php

namespace Tests\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogs
{
    /** @return Builder<ActivityLog> */
    public static function forEvent(string $event): Builder
    {
        return ActivityLog::query()->where('event', $event);
    }
}
