<?php

namespace App\Services;

use App\Models\LeadType;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LeadTypeService
 * Handles the business logic for Lead Types. 
 * Caching is automatically managed by LeadTypeObserver.
 */
class LeadTypeService
{
    private const CACHE_KEY = 'lead_types_all';

    /**
     * Get all lead types from cache or database.
     * 
     * @return Collection
     */
    public function list(): Collection
    {
        // Use rememberForever because LeadTypeObserver will handle cache invalidation
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return LeadType::orderBy('name')->get();
        });
    }

    /**
     * Create a new lead type.
     * 
     * @param array $data
     * @return LeadType
     */
    public function create(array $data): LeadType
    {
        // The Observer will automatically call Cache::forget
        return LeadType::create($data);
    }

    /**
     * Update an existing lead type.
     * 
     * @param LeadType $leadType
     * @param array $data
     * @return LeadType
     */
    public function update(LeadType $leadType, array $data): LeadType
    {
        // The Observer will automatically call Cache::forget
        $leadType->update($data);
        return $leadType;
    }
    /**
     * Safe delete a LeadType.
     * Prevent deletion if it is linked to any Leads.
     *
     * @param LeadType $leadType
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(LeadType $leadType): array
    {
        // Step 1: Check for related leads
        if ($leadType->leads()->count() > 0) {
            return [
                'success' => false,
                'message' => 'Cannot delete this Lead Type because it is assigned to existing leads.'
            ];
        }

        // Step 2: Soft delete
        $leadType->delete();

        return [
            'success' => true,
            'message' => 'Lead Type deleted successfully (soft deleted).'
        ];
    }
}
