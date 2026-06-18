<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\CapitalGovernorate;
use App\Models\OccasionDepartment;
use App\Models\Social;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        View::composer('*', function($view){
            $view->with('all_occasion_departments', OccasionDepartment::Active()->get());
            $view->with('all_capital_governorates', CapitalGovernorate::Active()->get());

            $view->with('sociales', Social::Active()->get());

            // $weather = getWeather();
            // $view->with('weather', $weather);

        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

    }
}
