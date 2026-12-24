<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::component('admin-sidebar', \App\View\Components\AdminSidebar::class);
        Blade::component('admin-navbar', \App\View\Components\AdminNavbar::class);
        Blade::component('admin-footer', \App\View\Components\AdminFooter::class);
        Blade::component('admin-card', \App\View\Components\AdminCard::class);
        Blade::component('admin-button', \App\View\Components\AdminButton::class);
        Blade::component('admin-input', \App\View\Components\AdminInput::class);
        Blade::component('admin-table', \App\View\Components\AdminTable::class);
        Blade::component('admin-modal', \App\View\Components\AdminModal::class);
        Blade::component('admin-alert', \App\View\Components\AdminAlert::class);
        Blade::component('product-card', \App\View\Components\ProductCard::class);

        Paginator::useTailwind();

        if (app()->environment('local')) {
            \Illuminate\Support\Facades\URL::forceScheme('http');
        }
    }
}

