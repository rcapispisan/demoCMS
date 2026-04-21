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
                    'footer_column_layout' => 'all',
                    'footer_alignment' => 'left',
                    'header_brand_title' => null,
                    'header_brand_subtitle' => null,
                ]));

                return;
            }

            $view->with('siteSettings', SiteSetting::current());
        });
    }
}
