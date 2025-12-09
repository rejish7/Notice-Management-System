<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;
use App\Http\ViewComposers\NavigationComposer;
use App\Http\ViewComposers\LatestNoticeComposer;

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
        // Share contact info with all views
        View::composer('*', function ($view) {
            $contactInfo = [
                'email' => Setting::getSetting('site_email'),
                'phone' => Setting::getSetting('site_phone'),
                'facebook' => Setting::getSetting('social_facebook'),
                'address' => Setting::getSetting('site_address')
            ];
            
            $metaDescription = Setting::getSetting('site_description');
            $metaKeywords = Setting::getSetting('site_keywords');
            
            $view->with(compact('contactInfo', 'metaDescription', 'metaKeywords'));
        });

        // Share navigation pages with all views
        View::composer('*', NavigationComposer::class);

        // Share latest notice with the header layout
        View::composer('frontend.layouts.header', LatestNoticeComposer::class);
    }
}
