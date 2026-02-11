<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\View\Composers\NavbarComposer;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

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
        // Register view composer for navbar
        View::composer('components.navbar', NavbarComposer::class);
        Schema::defaultStringLength(191);

        // Share WhatsApp number setting to all views
        View::composer('*', function ($view) {
            $view->with('whatsappNumber', Setting::get('whatsapp_number'));
        });
    }
}
