<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadType;
use App\Models\Person;
use App\Observers\ActivityObserver;
use App\Observers\ActivityTypeObserver;
use App\Observers\LeadSourceObserver;
use App\Observers\LeadTypeObserver;
use App\Policies\ActivityPolicy;
use App\Policies\ActivityTypePolicy;
use App\Policies\LeadPolicy;
use App\Policies\LeadSourcePolicy;
use App\Policies\LeadTypePolicy;
use App\Policies\PersonPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //Policies 
        Gate::policy(Person::class, PersonPolicy::class);
        Gate::policy(LeadType::class, LeadTypePolicy::class);
        Gate::policy(LeadSource::class, LeadSourcePolicy::class);
        Gate::policy(Lead::class, LeadPolicy::class);
        Gate::policy(Activity::class, ActivityPolicy::class);
        Gate::policy(ActivityType::class, ActivityTypePolicy::class);
        
        // Observers 
        LeadSource::observe(LeadSourceObserver::class);
        LeadType::observe(LeadTypeObserver::class);
        ActivityType::observe(ActivityTypeObserver::class);
        Activity::observe(ActivityObserver::class);


    }
}
