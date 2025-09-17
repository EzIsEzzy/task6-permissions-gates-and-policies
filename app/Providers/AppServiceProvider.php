<?php

namespace App\Providers;

use App\Policies\BlogPolicy;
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
        Gate::define('create-blog', [BlogPolicy::class, 'create']);
        Gate::define('update-blog', [BlogPolicy::class, 'update']);
        Gate::define('delete-blog', [BlogPolicy::class, 'delete']);
    }
}
