<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LeadType;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeadTypePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any lead types.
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
     * Determine whether the user can view a specific lead type.
     *
     * @param User $user
     * @param LeadType $leadType
     * @return bool
     */
    public function view(User $user, LeadType $leadType): bool
    {
        return $user->hasAnyRole(['Admin', 'Sales Owner']);
    }

    /**
     * Determine whether the user can create a lead type.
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
     * Determine whether the user can update a lead type.
     *
     * @param User $user
     * @param LeadType $leadType
     * @return bool
     */
    public function update(User $user, LeadType $leadType): bool
    {
        // Only Admin can update
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can delete a lead type.
     *
     * @param User $user
     * @param LeadType $leadType
     * @return bool
     */
    public function delete(User $user, LeadType $leadType): bool
    {
        // Only Admin can delete
        return $user->hasRole('Admin');
    }
}
