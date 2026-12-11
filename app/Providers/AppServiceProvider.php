<?php

namespace App\Providers;

use App\Services\TelemetryService;
use Illuminate\Support\Facades\Auth;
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
        View::composer('layouts.app', function ($view): void {
            if (! Auth::check()) {
                return;
            }

            $data = $view->getData();
            $snapshot = $data['telemetry'] ?? app(TelemetryService::class)->getSnapshot(Auth::user());
            $view->with('hudTelemetry', $snapshot);
        });
    }
}
