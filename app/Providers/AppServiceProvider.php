<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\HuggingFace\HuggingFaceService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(HuggingFaceService::class, function ($app) {
            return new HuggingFaceService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
