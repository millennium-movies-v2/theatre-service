<?php

namespace App\Providers;

use App\Repositories\Contracts\IAuditoriumRepo;
use App\Repositories\Eloquent\AuditoriumRepo;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IAuditoriumRepo::class, AuditoriumRepo::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
