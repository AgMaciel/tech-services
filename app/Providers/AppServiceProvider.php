<?php

namespace App\Providers;

use App\Models\Ticket;
use App\Models\CRM\Customer;
use App\Models\CRM\Opportunity;
use App\Policies\CustomerPolicy;
use App\Policies\OpportunityPolicy;
use App\Policies\TicketPolicy;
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
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Opportunity::class, OpportunityPolicy::class);
    }
}
