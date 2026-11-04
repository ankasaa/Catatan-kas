<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Autentikasi MVP hanya lewat Google. Paket Fortify tetap terpasang
        // untuk masa depan, tetapi route bawaannya tidak didaftarkan.
        Fortify::ignoreRoutes();
    }
}
