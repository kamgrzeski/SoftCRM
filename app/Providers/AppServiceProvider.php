<?php

namespace App\Providers;

use App\Services\DashboardService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function (BladeView $view): void {
            if (! $view->offsetExists('metrics')) {
                $view->with('metrics', app(DashboardService::class)->getCachedMetrics());
            }
        });
    }
}
