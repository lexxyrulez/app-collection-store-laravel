<?php

namespace App\Providers;

use App\Support\StoreTheme;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer(['layouts.store', 'store.index'], function (ViewInstance $view): void {
            $choice = request()->cookie('store_theme');

            $view->with([
                'themeChoice' => in_array($choice, StoreTheme::choices(), true) ? $choice : StoreTheme::AUTOMATIC,
                'theme' => StoreTheme::resolve(is_string($choice) ? $choice : null),
                'automaticTheme' => StoreTheme::resolve(StoreTheme::AUTOMATIC),
            ]);
        });
    }
}
