<?php

namespace App\Observers;

use App\Models\LeadSource;
use Illuminate\Support\Facades\Cache;

/**
 * Class LeadSourceObserver
 * Automatically manages Redis cache consistency when LeadSource data changes.
 * 
 * @package App\Observers
 */
class LeadSourceObserver
{
    private const CACHE_KEY = 'lead_sources_all';

    /**
     * Handle the LeadSource "saved" event (Created or Updated).
     * 
     * @param LeadSource $leadSource
     * @return void
     */
    public function saved(LeadSource $leadSource): void
    {
        $this->invalidateCache();
    }

    /**
     * Handle the LeadSource "deleted" event.
     * 
     * @param LeadSource $leadSource
     * @return void
     */
    public function deleted(LeadSource $leadSource): void
    {
        $this->invalidateCache();
    }

    /**
     * Clear the lead sources cache from Redis.
     * 
     * @return void
     */
    protected function invalidateCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
