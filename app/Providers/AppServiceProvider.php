<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        Paginator::useTailwind();

        View::composer('*', function ($view): void {
            $view->with(
                'useVite',
                is_file(public_path('hot'))
                || is_file(public_path('build/.vite/manifest.json'))
                || is_file(public_path('build/manifest.json'))
            );
        });
    }
}
