<?php

namespace App\Providers;

use App\Models\ChildProfile;
use App\Policies\ChildProfilePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(ChildProfile::class, ChildProfilePolicy::class);
    }
}