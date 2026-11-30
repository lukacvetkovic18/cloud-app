<?php

namespace App\Providers;

use App\Models\File;
use App\Models\User;
use App\Policies\FilePolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Gate::policy(File::class, FilePolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}