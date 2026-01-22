<?php


namespace App\Observers;

use App\Models\LeadType;
use Illuminate\Support\Facades\Cache;

/**
 * Class LeadTypeObserver
 * Manages Redis cache for Lead Types to ensure data consistency.
 */
class LeadTypeObserver
{
    private const CACHE_KEY = 'lead_types_all';

    /**
     * Handle the LeadType "saved" event (Created or Updated).
     */
    public function saved(LeadType $leadType): void
    {
        $this->invalidateCache();
    }

    /**
     * Handle the LeadType "deleted" event.
     */
    public function deleted(LeadType $leadType): void
    {
        $this->invalidateCache();
    }

    /**
     * Invalidate the lead types cache in Redis.
     */
    protected function invalidateCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
