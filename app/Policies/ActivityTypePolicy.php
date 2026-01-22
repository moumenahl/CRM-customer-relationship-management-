<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ActivityType;
use Illuminate\Auth\Access\HandlesAuthorization;

class ActivityTypePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any activity types.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        // Admin, Sales Owner, Manager can view
        return $user->hasAnyRole(['Admin', 'Sales Owner', 'Manager']);
    }

    /**
     * Determine whether the user can view a specific activity type.
     *
     * @param User $user
     * @param ActivityType $activityType
     * @return bool
     */
    public function view(User $user, ActivityType $activityType): bool
    {
        return $user->hasAnyRole(['Admin', 'Sales Owner', 'Manager']);
    }

    /**
     * Determine whether the user can create a activity type.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        // Only Admin can create
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can update a activity type.
     *
     * @param User $user
     * @param ActivityType $activityType
     * @return bool
     */
    public function update(User $user, ActivityType $activityType): bool
    {
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can delete a activity type.
     *
     * @param User $user
     * @param ActivityType $activityType
     * @return bool
     */
    public function delete(User $user, ActivityType $activityType): bool
    {
        return $user->hasRole('Admin');
    }
}
