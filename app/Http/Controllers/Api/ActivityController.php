<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Activity\ActivityStoreRequest;
use App\Http\Requests\Activity\ActivityUpdateRequest;
use App\Models\Activity;
use App\Models\User;
use App\Services\ActivityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class ActivityController
 *
 * Handles all API endpoints related to Activities.
 * This includes creating, updating, deleting activities
 * and retrieving system users for activity assignment.
 */
class ActivityController extends Controller
{
    /**
     * Activity business logic service.
     *
     * @var ActivityService
     */
    protected ActivityService $activityService;

    /**
     * Inject ActivityService dependency.
     *
     * @param ActivityService $activityService
     */
    public function __construct(ActivityService $activityService)
    {
        $this->activityService = $activityService;
    }
    
    /**
     * Display a paginated list of activities.
     *
     * Used in:
     * - Activities main section
     * - Person activities tab
     * - Lead activities tab
     *
     * Authorization:
     * - Controlled by ActivityPolicy::viewAny()
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        /**
         * Authorize viewing activities list.
         */
        $this->authorize('viewAny', Activity::class);

        $activities = $this->activityService->getActivities(
            $request->only(['status', 'activity_type_id'])
        );

        return $this->successResponse(
            $activities,
            'Activities retrieved successfully.'
        );
    }
    /**
     * Create a new Activity and link it to a Lead or Person.
     *
     * Authorization:
     * - Only users allowed by ActivityPolicy::create()
     *
     * @param ActivityStoreRequest $request
     * @return JsonResponse
     */
    public function store(ActivityStoreRequest $request): JsonResponse
    {
        /**
         * Authorize activity creation.
         */
        $this->authorize('create', Activity::class);

        $activity = $this->activityService
            ->createActivity($request->validated());

        return $this->successResponse(
            $activity->load('type'),
            'Activity created and linked successfully.',
            201
        );
    }
     /**
     * Display details of a single activity.
     *
     * Used when the user:
     * - Clicks on an activity from the activities list
     * - Opens activity details from Person or Lead page
     *
     * Authorization:
     * - Controlled by ActivityPolicy::view()
     *
     * @param Activity $activity Route-model bound Activity
     * @return JsonResponse
     */
    public function show(Activity $activity): JsonResponse
    {
        /**
         * Authorize viewing the activity.
         */
        $this->authorize('view', $activity);

        $activity = $this->activityService->getActivity($activity);

        return $this->successResponse(
            $activity,
            'Activity details retrieved successfully.'
        );
    }
    /**
     * Update an existing Activity.
     *
     * Authorization:
     * - Admins can update any activity
     * - Sales Owners can update only their own activities
     *
     * @param ActivityUpdateRequest $request
     * @param Activity              $activity  Route-model bound Activity
     *
     * @return JsonResponse
     */
    public function update(
        ActivityUpdateRequest $request,
        Activity $activity
    ): JsonResponse {
        /**
         * Authorize activity update.
         */
        $this->authorize('update', $activity);

        $updatedActivity = $this->activityService
            ->updateActivity($activity, $request->validated());

        return $this->successResponse(
            $updatedActivity->load('type'),
            'Activity updated successfully.'
        );
    }

    /**
     * Retrieve system users that can be assigned to an activity.
     *
     * Used to populate participants dropdown in the activity modal.
     * Only Admins and Sales Owners are returned.
     *
     * @return JsonResponse
     */
    public function getParticipants(): JsonResponse
    {
        $users = User::role(['Admin', 'Sales Owner'])
            ->get(['id', 'name']);

        return $this->successResponse(
            $users,
            'System users retrieved successfully.'
        );
    }

    /**
     * Delete an Activity.
     *
     * This endpoint is triggered after the user confirms
     * the deletion action from the UI confirmation modal.
     *
     * Authorization:
     * - Admins can delete any activity
     * - Sales Owners can delete only their own activities
     *
     * @param Activity $activity  Route-model bound Activity
     * @return JsonResponse
     */
    public function destroy(Activity $activity): JsonResponse
    {
        /**
         * Authorize activity deletion.
         */
        $this->authorize('delete', $activity);

        $this->activityService->deleteActivity($activity);

        return $this->successResponse(
            null,
            'Activity deleted successfully.'
        );
    }
}
