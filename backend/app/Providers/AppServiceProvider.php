<?php

namespace App\Providers;

use App\Models\Place;
use App\Models\Review;
use App\Observers\PlaceObserver;
use App\Observers\ReviewObserver;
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
        // Register observers
        Place::observe(PlaceObserver::class);
        Review::observe(ReviewObserver::class);
    }
}
