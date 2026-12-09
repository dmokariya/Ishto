<?php

namespace App\Providers;

use App\Country;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // The country list feeds the header on every page, but on a fresh install
        // the table does not exist yet: artisan migrate would fail here before it
        // had a chance to create it.
        if (!Schema::hasTable('countries')) {
            view()->share('countries', array());
            return;
        }

        view()->share('countries', Country::all()->toArray());
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
