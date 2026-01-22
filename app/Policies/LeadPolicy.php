<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeadPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any leads (list / Kanban)
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin') || $user->hasRole('Sales Owner');
    }

    /**
     * Determine if the user can view a specific lead
     */
    public function view(User $user, Lead $lead): bool
    {
        if ($user->hasRole('Admin')) {
            return true; // Admin sees everything
        }

        if ($user->hasRole('Sales Owner')) {
            return $lead->sales_owner_id === $user->id; // Sales only their leads
        }

        return false;
    }

    /**
     * Determine if the user can create a lead
     */
    public function create(User $user): bool
    {
        // Only Admin can create leads
        return $user->hasRole('Admin');
    }

    /**
     * Determine if the user can update a lead
     */
    public function update(User $user, Lead $lead): bool
    {
        if ($user->hasRole('Admin')) return true;

        if ($user->hasRole('Sales Owner')) {
            return $lead->sales_owner_id === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can delete a lead
     */
    public function delete(User $user, Lead $lead): bool
    {
        if ($user->hasRole('Admin')) return true;

        if ($user->hasRole('Sales Owner')) {
            return $lead->sales_owner_id === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can move a lead (Kanban)
     */
    public function move(User $user, Lead $lead): bool
    {
        return $this->update($user, $lead);
    }
}
