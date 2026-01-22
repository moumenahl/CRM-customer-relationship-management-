<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\person\SearchPersonRequest;
use App\Http\Requests\person\StorePersonRequest;
use App\Http\Requests\person\UpdatePersonRequest;
use App\Models\Person;
use App\Services\PersonService;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    /**
     * Display a list of Persons for the authenticated Sales Owner.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Authorize viewing the list
        $this->authorize('viewAny', Person::class);

        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            $persons = Person::with(['emails', 'phones', 'salesOwner'])->get();
        } else {
            $persons = Person::where('sales_owner_id', $user->id)
                ->with(['emails', 'phones', 'salesOwner'])
                ->get();
        }

        return $this->successResponse($persons, 'List of persons');
    }

    /**
     * Store a newly created Person.
     *
     * @param StorePersonRequest $request
     * @param PersonService $personService
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StorePersonRequest $request, PersonService $personService)
    {
        // Authorize creating a person
        $this->authorize('create', Person::class);

        $person = $personService->create($request->validated(), $request->user()->id);

        return $this->successResponse($person, 'Person created successfully', 201);
    }

    /**
     * Display the specified Person.
     *
     * @param Person $person
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Person $person)
    {
        // Authorize viewing this person
        $this->authorize('view', $person);

        return $this->successResponse($person->load(['emails', 'phones', 'salesOwner']));
    }

    /**
     * Update the specified Person.
     *
     * @param UpdatePersonRequest $request
     * @param Person $person
     * @param PersonService $personService
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdatePersonRequest $request, Person $person, PersonService $personService)
    {
        // Authorize updating this person
        $this->authorize('update', $person);

        $updatedPerson = $personService->update($person, $request->validated());

        return $this->successResponse($updatedPerson, 'Person updated successfully');
    }

    /**
     * Delete the specified Person.
     *
     * @param Person $person
     * @param PersonService $personService
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Person $person, PersonService $personService)
    {
        // Authorize deleting this person
        $this->authorize('delete', $person);

        $personService->delete($person);

        return $this->successResponse(null, 'Person deleted successfully');
    }
    /**
     * Advanced search for Persons (name, email, phone)
     *
     * @param SearchPersonRequest $request
     * @param PersonService $personService
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(SearchPersonRequest $request, PersonService $personService)
    {
        $persons = $personService->advancedSearch(
            $request->only(['name', 'email', 'phone']),
            $request->user()
        );

        return $this->successResponse($persons, 'Advanced search results');
    }
}
