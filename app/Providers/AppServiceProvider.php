<?php

namespace App\Providers;

use App\Models\StoreSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('*', function ($view): void {
            $request = request();

            if (! $request->attributes->has('site_logo_path')) {
                $request->attributes->set(
                    'site_logo_path',
                    StoreSetting::where('key', 'site_logo')->value('value')
                );
            }

            $view->with('siteLogoPath', $request->attributes->get('site_logo_path'));
        });
    }
}
