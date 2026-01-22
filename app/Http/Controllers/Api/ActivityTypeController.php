<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityType;
use App\Services\ActivityTypeService;
use Illuminate\Http\JsonResponse;

class ActivityTypeController extends Controller
{
    protected ActivityTypeService $typeService;

    public function __construct(ActivityTypeService $typeService)
    {
        $this->typeService = $typeService;
    }

    /**
     * Display a listing of cached activity types.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        // Authorize view
        $this->authorize('viewAny', ActivityType::class);

        $types = $this->typeService->list();
        return $this->successResponse($types, 'Activity types retrieved successfully.');
    }

    /**
     * Destroy an ActivityType safely.
     * Prevent deletion if linked to activities.
     *
     * @param ActivityType $activityType
     * @return JsonResponse
     */
    public function destroy(ActivityType $activityType): JsonResponse
    {
        // Authorize delete
        $this->authorize('delete', $activityType);

        $result = $this->typeService->delete($activityType);

        if (!empty($result['success']) && $result['success'] === true) {
            return $this->deletedResponse($result['message']);
        }

        return $this->errorResponse($result['message'], 400);
    }
}
