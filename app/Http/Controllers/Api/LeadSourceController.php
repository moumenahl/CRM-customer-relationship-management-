<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadSource\StoreLeadSourceRequest;
use App\Http\Requests\LeadSource\UpdateLeadSourceRequest;
use App\Models\LeadSource;
use App\Services\LeadSourceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Redis;

class LeadSourceController extends Controller
{
    protected LeadSourceService $service;

    public function __construct(LeadSourceService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of lead sources.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        // Authorize view
        $this->authorize('viewAny', LeadSource::class);

        $sources = $this->service->list();

        return $this->successResponse(
            $sources,
            'Lead sources retrieved successfully'
        );
    }

    /**
     * Store a newly created lead source.
     *
     * @param StoreLeadSourceRequest $request
     * @return JsonResponse
     */
    public function store(StoreLeadSourceRequest $request): JsonResponse
    {
        // Authorize creation
        $this->authorize('create', LeadSource::class);

        $source = $this->service->create($request->validated());

        return $this->successResponse(
            $source,
            'Lead source created successfully',
            201
        );
    }

    /**
     * Update the specified lead source.
     *
     * @param UpdateLeadSourceRequest $request
     * @param LeadSource $leadSource
     * @return JsonResponse
     */
    public function update(UpdateLeadSourceRequest $request, LeadSource $leadSource): JsonResponse
    {
        // Authorize update
        $this->authorize('update', $leadSource);

        $updatedSource = $this->service->update($leadSource, $request->validated());

        return $this->successResponse(
            $updatedSource,
            'Lead source updated successfully'
        );
    }

    /**
     * Destroy a LeadSource safely.
     * Prevent deletion if linked to leads.
     *
     * @param LeadSource $leadSource
     * @return JsonResponse
     */
    public function destroy(LeadSource $leadSource): JsonResponse
    {
        // Authorize delete
        $this->authorize('delete', $leadSource);

        $result = $this->service->delete($leadSource);

        if (!empty($result['success']) && $result['success'] === true) {
            return $this->deletedResponse($result['message']);
        }

        return $this->errorResponse($result['message'], 400);
    }
}
