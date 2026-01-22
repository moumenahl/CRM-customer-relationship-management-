<?php

namespace App\Policies;

use App\Models\Person;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy class to handle authorization for Person model.
 *
 * This policy ensures that only users with the appropriate roles or permissions
 * can view, create, update, or delete persons in the CRM system.
 */
class PersonPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any persons.
     *
     * This is used for listing all persons (index method).
     * - Admins can view all persons.
     * - Sales Owners can only view persons assigned to them.
     *
     * @param  User  $user  The authenticated user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin') || $user->hasRole('Sales Owner');
    }

    /**
     * Determine whether the user can view a specific person.
     *
     * - Admins can view any person.
     * - Sales Owners can only view persons assigned to them.
     *
     * @param  User   $user    The authenticated user
     * @param  Person $person  The person instance
     * @return bool
     */
    public function view(User $user, Person $person): bool
    {
        return $user->hasRole('Admin') || $person->sales_owner_id === $user->id;
    }

    /**
     * Determine whether the user can create a new person.
     *
     * - Admins and Sales Owners with 'add person' permission can create a person.
     *
     * @param  User  $user  The authenticated user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->can('add person');
    }

    /**
     * Determine whether the user can update a specific person.
     *
     * - Admins can update any person.
     * - Sales Owners can update persons assigned to them.
     *
     * @param  User   $user    The authenticated user
     * @param  Person $person  The person instance
     * @return bool
     */
    public function update(User $user, Person $person): bool
    {
        return $user->hasRole('Admin') || $person->sales_owner_id === $user->id;
    }

    /**
     * Determine whether the user can delete a specific person.
     *
     * - Admins can delete any person.
     * - Sales Owners can delete persons assigned to them.
     *
     * @param  User   $user    The authenticated user
     * @param  Person $person  The person instance
     * @return bool
     */
    public function delete(User $user, Person $person): bool
    {
        return $user->hasRole('Admin') || $person->sales_owner_id === $user->id;
    }
    /**
     * Determine if the user can search for persons.
     *
     * Admin can search all persons.
     * Sales Owner can only search persons assigned to them.
     *
     * @param User $user
     * @return bool
     */
    public function search(User $user)
    {
        // Admin can search all
        if ($user->hasRole('Admin')) {
            return true;
        }

        // Sales Owner can search only their own persons
        return $user->hasRole('Sales Owner');
    }


}
