<?php

namespace App\Services;

use App\Models\ActivityType;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ActivityTypeService
 * Handles business logic for Activity Types with Redis caching.
 */
class ActivityTypeService
{
    private const CACHE_KEY = 'activity_types_all';

    /**
     * List all activity types from cache.
     * 
     * @return Collection
     */
    public function list(): Collection
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return ActivityType::orderBy('name')->get();
        });
    }

    /**
     * Create a new activity type.
     */
    public function create(array $data): ActivityType
    {
        return ActivityType::create($data);
    }

    /**
     * Safe delete an ActivityType.
     * Prevent deletion if it is linked to any Activities.
     *
     * @param ActivityType $activityType
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(ActivityType $activityType): array
    {
        if ($activityType->activities()->count() > 0) {
            return [
                'success' => false,
                'message' => 'Cannot delete this Activity Type because it is assigned to existing activities.'
            ];
        }

        $activityType->delete();

        return [
            'success' => true,
            'message' => 'Activity Type deleted successfully (soft deleted).'
        ];
    }
}
