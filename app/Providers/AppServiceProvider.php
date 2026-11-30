<?php

namespace App\Providers;

use App\Models\StoreSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            URL::forceScheme('https');
        } elseif (app()->environment('production') || isset($_SERVER['VERCEL']) || env('VERCEL')) {
            URL::forceScheme('https');
        }

        // Bagikan pengaturan toko ke semua view secara aman (1x query per request)
        View::composer('*', function ($view) {
            static $cachedSetting = null;
            static $loaded = false;

            if (!$loaded) {
                $loaded = true;
                try {
                    if (Schema::hasTable('store_settings')) {
                        $cachedSetting = StoreSetting::current();
                    }
                } catch (\Throwable $e) {
                    $cachedSetting = null;
                }
            }

            $view->with('storeSetting', $cachedSetting);
        });
    }
}
