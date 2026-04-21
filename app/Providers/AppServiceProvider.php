<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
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
        View::composer('layouts.public', function ($view): void {
            if (! Schema::hasTable('site_settings')) {
                $view->with('siteSettings', new SiteSetting([
                    'header_brand_title' => null,
                    'header_brand_subtitle' => null,
                    'footer_location_text' => null,
                    'footer_phone_text' => null,
                    'footer_email_text' => null,
                    'footer_map_page_slug' => null,
                    'lawyers_page_slug' => null,
                ]));

                return;
            }

            $view->with('siteSettings', SiteSetting::current());
        });
    }
}
