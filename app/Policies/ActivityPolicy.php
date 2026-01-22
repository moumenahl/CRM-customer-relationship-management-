<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;

/**
 * Class ActivityPolicy
 *
 * Handles authorization logic for Activity actions.
 */
class ActivityPolicy
{
    /**
     * Determine whether the user can view any activities.
     *
     * Used when listing activities in:
     * - Activities section
     * - Person details page
     * - Lead details page
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Sales Owner']);
    }

    /**
     * Determine whether the user can view a specific activity.
     *
     * @param User     $user
     * @param Activity $activity
     * @return bool
     */
    public function view(User $user, Activity $activity): bool
    {
        return $user->hasAnyRole(['Admin', 'Sales Owner']);
    }

    /**
     * Determine whether the user can create activities.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Sales Owner']);
    }

    /**
     * Determine whether the user can update an activity.
     *
     * @param User     $user
     * @param Activity $activity
     * @return bool
     */
    public function update(User $user, Activity $activity): bool
    {
        /**
         * Admins can update any activity.
         * Sales Owners can update activities assigned to them.
         */
        return $user->hasRole('Admin') ||
               ($user->hasRole('Sales Owner') && $activity->user_id === $user->id);
    }

    /**
     * Determine whether the user can delete an activity.
     *
     * This method is used in all delete flows:
     * - From Person details page
     * - From Lead details page
     * - From Activities section
     *
     * @param User     $user
     * @param Activity $activity
     * @return bool
     */
    public function delete(User $user, Activity $activity): bool
    {
        /**
         * Admins can delete any activity.
         * Sales Owners can delete only their own activities.
         */
        return $user->hasRole('Admin') ||
               ($user->hasRole('Sales Owner') && $activity->user_id === $user->id);
    }
}
