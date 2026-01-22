<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadType\StoreLeadTypeRequest;
use App\Http\Requests\LeadType\UpdateLeadTypeRequest;
use App\Models\LeadType;
use App\Services\LeadTypeService;
use Illuminate\Http\JsonResponse;

class LeadTypeController extends Controller
{
    protected LeadTypeService $service;

    public function __construct(LeadTypeService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of lead types
     */
    public function index()
{
    // Authorization: Admin, Sales Owner can view
    $this->authorize('viewAny', LeadType::class);

    $types = $this->service->list();

    return $this->successResponse(
        $types,
        'Lead types retrieved successfully'
    );
}

public function store(StoreLeadTypeRequest $request)
{
    // Authorization: Only Admin can create
    $this->authorize('create', LeadType::class);

    $type = $this->service->create($request->validated());

    return $this->successResponse(
        $type,
        'Lead type created successfully',
        201
    );
}

public function update(UpdateLeadTypeRequest $request, LeadType $leadType)
{
    // Authorization: Only Admin can update
    $this->authorize('update', $leadType);

    $updatedType = $this->service->update($leadType, $request->validated());

    return $this->successResponse(
        $updatedType,
        'Lead type updated successfully'
    );
}

public function destroy(LeadType $leadType): JsonResponse
{
    // Authorization: Only Admin can delete
    $this->authorize('delete', $leadType);

    $result = $this->service->delete($leadType);

    if (!empty($result['success']) && $result['success'] === true) {
        return $this->deletedResponse($result['message']);
    }

    return $this->errorResponse($result['message'], 400);
}
}