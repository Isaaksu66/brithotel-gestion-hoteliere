<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // pagination au style Bootstrap 5 (le site utilise Bootstrap)
        Paginator::useBootstrapFive();
    }
}
