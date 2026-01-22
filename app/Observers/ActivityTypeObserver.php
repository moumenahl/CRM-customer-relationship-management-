<?php

namespace App\Observers;

use App\Models\ActivityType;
use Illuminate\Support\Facades\Cache;

/**
 * Class ActivityTypeObserver
 * Automatically manages Redis cache for Activity Types.
 */
class ActivityTypeObserver
{
    private const CACHE_KEY = 'activity_types_all';

    /**
     * Handle the ActivityType "saved" event.
     */
    public function saved(ActivityType $activityType): void
    {
        $this->invalidateCache();
    }

    /**
     * Handle the ActivityType "deleted" event.
     */
    public function deleted(ActivityType $activityType): void
    {
        $this->invalidateCache();
    }

    /**
     * Clear cache from Redis.
     */
    protected function invalidateCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
