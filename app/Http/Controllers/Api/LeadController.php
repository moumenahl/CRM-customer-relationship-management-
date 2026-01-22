<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lead\LeadStoreRequest;
use App\Http\Requests\Lead\LeadUpdateRequest;
use App\Models\Lead;
use App\Services\LeadService;
use App\Services\LeadSourceService;
use App\Services\LeadTypeService;
use App\Models\User;
use App\Models\Person;
use Illuminate\Http\JsonResponse;

/**
 * Class LeadController
 * Handles Lead API requests with minimal logic, delegating to LeadService.
 */
class LeadController extends Controller
{
    protected LeadService $leadService;
    protected LeadSourceService $sourceService;
    protected LeadTypeService $typeService;

    /**
     * LeadController constructor.
     * 
     * @param LeadService $leadService
     * @param LeadSourceService $sourceService
     * @param LeadTypeService $typeService
     */
    public function __construct(
        LeadService $leadService, 
        LeadSourceService $sourceService, 
        LeadTypeService $typeService
    ) {
        $this->leadService = $leadService;
        $this->sourceService = $sourceService;
        $this->typeService = $typeService;
    }

    /**
     * Prepare data for the lead creation form.
     * Fetches cached sources and types for the dropdown menus.
     * 
     * @return JsonResponse
     */
    public function create(): JsonResponse
    {
        $data = [
            'sources' => $this->sourceService->list(), // Fetched from Redis
            'types'   => $this->typeService->list(),   // Fetched from Redis
            'sales_owners' => User::role('Sales Owner')->get(['id', 'name']),
            'persons' => Person::all(['id', 'name']),
        ];

        return $this->successResponse($data, 'Dropdown data for lead creation retrieved.');
    }

    /**
     * Store a newly created Lead.
     * 
     * @param LeadStoreRequest $request
     * @return JsonResponse
     */
    public function store(LeadStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Lead::class); 
        // The service handles the logic and the try-catch
        $lead = $this->leadService->createLead($request->validated());

        return $this->successResponse(
            $lead->load(['person.emails', 'person.phones', 'source', 'type', 'pipeline', 'stage']),
            'Lead created successfully', 
            201
        );
    }

    /**
     * Kanban / List view
     * Supports filters: pipeline_id, stage_id, search
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);
        $filters = request()->only(['pipeline_id','stage_id','search']);
        $leads = $this->leadService->getLeads($filters);

        return $this->successResponse($leads, 'Leads retrieved successfully');
    }

    /**
     * Move Lead to another Stage / Pipeline (Kanban Drag & Drop)
     */
    public function move(int $id): JsonResponse
    {
        $lead = $this->leadService->getLeadById($id);
        $this->authorize('move', $lead);
        $data = request()->validate([
            'pipeline_id' => 'required|exists:pipelines,id',
            'stage_id' => 'required|exists:stages,id',
        ]);

        $lead = $this->leadService->moveLead($id, $data['pipeline_id'], $data['stage_id']);

        return $this->successResponse($lead, 'Lead moved successfully');
    }

    /**
     * Show Lead Detail
     */
    public function show(int $id): JsonResponse
    {
        $lead = $this->leadService->getLeadById($id);
        $this->authorize('view', $lead);
        return $this->successResponse($lead, 'Lead details retrieved');
    }

    /**
     * Update Lead + Person + Emails + Phones
     */
    public function update(LeadUpdateRequest $request, int $id): JsonResponse
    {
        $lead = $this->leadService->getLeadById($id);
        $this->authorize('update', $lead); 
        $lead = $this->leadService->updateLead($id, $request->validated());

        return $this->successResponse($lead->load(['person','person.emails','person.phones','source','type','salesOwner','pipeline','stage']), 'Lead updated successfully');
    }

    public function destroy(int $id)
    {
     $lead = $this->leadService->getLeadById($id);

    $this->authorize('delete', $lead); // Policy: Admin or Sales Owner responsible

    $this->leadService->deleteLead($id);

    return $this->successResponse([], 'Lead and associated activities deleted successfully');
    }

}
