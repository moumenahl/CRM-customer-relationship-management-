<?php

namespace App\Services;

use App\Models\LeadSource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LeadSourceService
 * Handles the business logic for Lead Source management with integrated caching.
 * 
 * @package App\Services
 */
class LeadSourceService
{
    private const CACHE_KEY = 'lead_sources_all';

    /**
     * Retrieve all lead sources from cache or database.
     * 
     * @return Collection
     */
    public function list(): Collection
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return LeadSource::orderBy('name')->get();
        });
    }

    /**
     * Create a new lead source.
     * Caching is handled automatically by LeadSourceObserver.
     * 
     * @param array $data
     * @return LeadSource
     */
    public function create(array $data): LeadSource
    {
        return LeadSource::create($data);
    }

    /**
     * Update an existing lead source.
     * Caching is handled automatically by LeadSourceObserver.
     * 
     * @param LeadSource $leadSource
     * @param array $data
     * @return LeadSource
     */
    public function update(LeadSource $leadSource, array $data): LeadSource
    {
        $leadSource->update($data);
        return $leadSource;
    }
    /**
     * Safe delete a LeadSource.
     * Prevent deletion if it is linked to any Leads.
     *
     * @param LeadSource $leadSource
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(LeadSource $leadSource): array
    {
        if ($leadSource->leads()->count() > 0) {
            return [
                'success' => false,
                'message' => 'Cannot delete this Lead Source because it is assigned to existing leads.'
            ];
        }

        $leadSource->delete();

        return [
            'success' => true,
            'message' => 'Lead Source deleted successfully (soft deleted).'
        ];
    }
}
