<?php

namespace App\Providers;

use App\Services\SchedulerService;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
        SchedulerService::class,
        fn() => new SchedulerService(config('app.timezone'))
    );

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
