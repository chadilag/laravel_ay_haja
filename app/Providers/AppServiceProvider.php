<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema; // ← ajouter cette ligne
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ijoi
    }

    public function boot(): void
    {
        Schema::defaultStringLength(190); // ← aussi "Length" à la fin
    }
}