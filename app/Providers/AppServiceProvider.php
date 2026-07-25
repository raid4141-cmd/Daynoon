<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        Paginator::defaultView('vendor.pagination.tailwind');

        View::share('brand', config('branding'));

        View::composer('*', function ($view) {
            static $appSettings;

            if ($appSettings === null) {
                try {
                    $appSettings = Setting::forViews();
                } catch (\Throwable) {
                    $appSettings = Setting::defaults();
                }
            }

            $view->with('appSettings', $appSettings);
        });
    }
}
