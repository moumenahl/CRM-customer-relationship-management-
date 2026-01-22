<?php

namespace App\Services;

use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PersonService
{
    /**
     * Create a new Person along with emails and phones.
     *
     * @param array $data Validated person data
     * @param int|null $salesOwnerId Optional Sales Owner ID, defaults to authenticated user
     * @return Person
     * @throws ValidationException if Sales Owner is invalid
     */
public function create(array $data, ?int $salesOwnerId = null): Person
{
    return DB::transaction(function () use ($data) {

        // Use sales_owner_id from request if provided, otherwise fallback to logged-in user
        $salesOwnerId = !empty($data['sales_owner_id']) ? (int)$data['sales_owner_id'] : Auth::id();

        // Check if the user exists and has role 'Sales Owner'
        $salesOwner = User::find($salesOwnerId);
        if (!$salesOwner || !$salesOwner->hasRole('Sales Owner')) {
            throw ValidationException::withMessages([
                'sales_owner_id' => ['Selected user is not a valid Sales Owner.']
            ]);
        }

        // Create the Person
        $person = Person::create([
            'name' => $data['name'],
            'job_title' => $data['job_title'] ?? null,
            'sales_owner_id' => $salesOwnerId,
        ]);

        // Create emails if provided
        foreach ($data['emails'] ?? [] as $email) {
            $person->emails()->create([
                'email' => $email['email'],
                'type'  => $email['type'] ?? 'Work',
            ]);
        }

        // Create phone numbers if provided
        foreach ($data['phones'] ?? [] as $phone) {
            $person->phones()->create([
                'phone_number' => $phone['phone_number'],
                'type' => $phone['type'] ?? 'Work',
            ]);
        }

        // Load relationships for response
        return $person->load('emails', 'phones', 'salesOwner');
    });
}


    /**
     * Update an existing Person along with emails and phones.
     *
     * @param Person $person
     * @param array $data
     * @return Person
     */
    public function update(Person $person, array $data): Person
    {
        // Update basic fields
        $person->update([
            'name' => $data['name'] ?? $person->name,
            'job_title' => $data['job_title'] ?? $person->job_title,
        ]);

        // Update emails
        if (isset($data['emails'])) {
            $person->emails()->delete();
            foreach ($data['emails'] as $email) {
                $person->emails()->create([
                    'email' => $email['email'],
                    'type' => $email['type'] ?? 'Work',
                ]);
            }
        }

        // Update phone numbers
        if (isset($data['phones'])) {
            $person->phones()->delete();
            foreach ($data['phones'] as $phone) {
                $person->phones()->create([
                    'phone_number' => $phone['phone_number'],
                    'type' => $phone['type'] ?? 'Work',
                ]);
            }
        }

        return $person->load('emails', 'phones', 'salesOwner');
    }

/**
     * Delete a Person safely.
     *
     * Business rule:
     * - A Person cannot be deleted if it has any related Leads
     *
     * @param Person $person
     * @return array
     */
    public function delete(Person $person): array
    {
        // Check if the person is linked to any leads
        if ($person->leads()->exists()) {
            return [
                'success' => false,
                'message' => 'This person cannot be deleted because it is linked to one or more leads.'
            ];
        }

        // Delete related contact data first
        $person->emails()->delete();
        $person->phones()->delete();

        // Delete the person record
        $person->delete();

        return [
            'success' => true,
            'message' => 'Person deleted successfully.'
        ];
    }

    public function advancedSearch(array $filters, ?User $user = null)
    {
        $user = $user ?? Auth::user();

        // Check policy
        if (Gate::denies('search', Person::class)) {
            throw ValidationException::withMessages([
                'authorization' => ['You are not authorized to search persons.']
            ]);
        }

        $query = Person::query()->with(['emails', 'phones', 'salesOwner']);

        // Limit to own persons if not Admin
        if (!$user->hasRole('Admin')) {
            $query->where('sales_owner_id', $user->id);
        }

        // Filter by name
        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        // Filter by email
        if (!empty($filters['email'])) {
            $query->whereHas('emails', function($q) use ($filters) {
                $q->where('email', 'like', '%' . $filters['email'] . '%');
            });
        }

        // Filter by phone number
        if (!empty($filters['phone'])) {
            $query->whereHas('phones', function($q) use ($filters) {
                $q->where('phone_number', 'like', '%' . $filters['phone'] . '%');
            });
        }

        return $query->get();
    }

}
