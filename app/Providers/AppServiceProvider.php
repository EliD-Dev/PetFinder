<?php

namespace App\Providers;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\Report;
use App\Models\Shelter;
use App\Policies\AdoptionRequestPolicy;
use App\Policies\AnimalPolicy;
use App\Policies\ReportPolicy;
use App\Policies\ShelterPolicy;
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
        // Register all policies
        Gate::policy(Animal::class, AnimalPolicy::class);
        Gate::policy(AdoptionRequest::class, AdoptionRequestPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(Shelter::class, ShelterPolicy::class);
    }
}

