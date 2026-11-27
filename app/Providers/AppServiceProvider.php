<?php

namespace App\Providers;

use App\Services\AppConfig\AppConfigService;
use App\Services\Auth\CurrentUserContext;
use App\Services\Mutation\MutationLifecycle;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CurrentUserContext::class);
        $this->app->scoped(MutationLifecycle::class);
    }

    public function boot(): void
    {
        $timezone = AppConfigService::runtimeValues()['app_timezone'] ?? 'Asia/Jakarta';
        if (! in_array($timezone, \DateTimeZone::listIdentifiers(), true)) {
            $timezone = 'Asia/Jakarta';
        }
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
    }
}
