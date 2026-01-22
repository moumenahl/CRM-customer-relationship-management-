<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LeadSource;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeadSourcePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any lead sources.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        // Admin, Sales Owner can view
        return $user->hasAnyRole(['Admin', 'Sales Owner']);
    }

    /**
     * Determine whether the user can view a specific lead source.
     *
     * @param User $user
     * @param LeadSource $leadSource
     * @return bool
     */
    public function view(User $user, LeadSource $leadSource): bool
    {
        return $user->hasAnyRole(['Admin', 'Sales Owner']);
    }

    /**
     * Determine whether the user can create a lead source.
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
     * Determine whether the user can update a lead source.
     *
     * @param User $user
     * @param LeadSource $leadSource
     * @return bool
     */
    public function update(User $user, LeadSource $leadSource): bool
    {
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can delete a lead source.
     *
     * @param User $user
     * @param LeadSource $leadSource
     * @return bool
     */
    public function delete(User $user, LeadSource $leadSource): bool
    {
        return $user->hasRole('Admin');
    }
}
