<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
         // set the locale from session (or fallback to app.locale)
    $locale = session('locale', config('app.locale'));
    app()->setLocale($locale);

        Paginator::useBootstrapFive();

    }
}
