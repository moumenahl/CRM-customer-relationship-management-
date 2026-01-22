<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Lead;
use App\Models\Person;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Class ActivityService
 * Handles the business logic for creating activities linked to Leads or Persons.
 */
class ActivityService
{
    /**
     * Create a polymorphic activity and ensure the target model exists.
     * 
     * @param array $data
     * @return Activity
     * @throws Exception
     */
    public function createActivity(array $data): Activity
    {
        return DB::transaction(function () use ($data) {
            // 1. Determine the target model class (Lead or Person)
            $targetClass = (strtolower($data['activitable_type']) === 'lead') 
                ? Lead::class 
                : Person::class;

            /**
             * 2. Critical Check: Ensure the target (Lead or Person) actually exists.
             * If not found, findOrFail will throw a ModelNotFoundException.
             */
            $targetClass::findOrFail($data['activitable_id']);

            // 3. Create the Activity record
            return Activity::create([
                'title'            => $data['title'],
                'description'      => $data['description'] ?? null,
                'activity_type_id' => $data['activity_type_id'],
                'schedule_from'    => $data['schedule_from'],
                'schedule_to'      => $data['schedule_to'],
                'location'         => $data['location'],
                'status'           => $data['status'] ?? 'Pending',

                // The System User (Admin or Sales Owner) selected from the modal
                'user_id'          => $data['user_id'], 
                
                // The Polymorphic relation (The target Person or Lead)
                'activitable_id'   => $data['activitable_id'],
                'activitable_type' => $targetClass,
                
                // Optional: Tracking the user who performed the action
                'created_by'       => auth()->id(), 
            ]);
        });
    }
    /**
     * Update an existing Activity and ensure its polymorphic target exists.
     *
     * @param Activity $activity  The activity instance to be updated
     * @param array    $data      Validated request data
     *
     * @return Activity
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function updateActivity(Activity $activity, array $data): Activity
    {
        return DB::transaction(function () use ($activity, $data) {

            /**
             * Determine the polymorphic target model.
             * Only Lead or Person are allowed.
             */
            $targetClass = strtolower($data['activitable_type']) === 'lead'
                ? Lead::class
                : Person::class;

            /**
             * Critical integrity check:
             * Ensure the related Lead or Person exists before updating.
             */
            $targetClass::findOrFail($data['activitable_id']);

            /**
             * Update activity fields.
             * Polymorphic relation is stored using the fully qualified class name.
             */
            $activity->update([
                'title'            => $data['title'],
                'description'      => $data['description'] ?? null,
                'activity_type_id' => $data['activity_type_id'],
                'schedule_from'    => $data['schedule_from'],
                'schedule_to'      => $data['schedule_to'],
                'location'         => $data['location'],
                'status'           => $data['status'],
                'user_id'          => $data['user_id'],
                'activitable_id'   => $data['activitable_id'],
                'activitable_type' => $targetClass,
            ]);

            return $activity;
        });
    }
    
    /**
     * Delete an existing Activity.
     *
     * This method is used in all delete flows:
     * - From Person details page
     * - From Lead details page
     * - From Activities section
     *
     * @param Activity $activity
     * @return void
     */
    public function deleteActivity(Activity $activity): void
    {
        DB::transaction(function () use ($activity) {

            /**
             * Soft delete or hard delete can be applied here
             * depending on the model configuration.
             */
            $activity->delete();
        });
    }
      /**
     * Retrieve a paginated list of activities.
     *
     * This method is used in:
     * - Activities section
     * - Person activities tab
     * - Lead activities tab
     *
     * @param array $filters Optional filters (type, status, user, etc.)
     * @return LengthAwarePaginator
     */
    public function getActivities(array $filters = []): LengthAwarePaginator
    {
        return Activity::query()
            ->with(['type', 'user', 'activitable'])
            ->when($filters['status'] ?? null, fn ($q, $status) =>
                $q->where('status', $status)
            )
            ->when($filters['activity_type_id'] ?? null, fn ($q, $typeId) =>
                $q->where('activity_type_id', $typeId)
            )
            ->latest()
            ->paginate(15);
    }

    /**
     * Retrieve details of a single activity.
     *
     * @param Activity $activity
     * @return Activity
     */
    public function getActivity(Activity $activity): Activity
    {
        /**
         * Load all required relations for the activity details page.
         */
        return $activity->load([
            'type',
            'user',
            'activitable',
        ]);
    }
}
