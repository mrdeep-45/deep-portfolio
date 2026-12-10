<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Hosts like Render terminate HTTPS at a proxy; force https links in production.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
