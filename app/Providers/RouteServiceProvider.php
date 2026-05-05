<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

protected function mapApiRoutes()
{
    Route::prefix('api')  // ← Ce préfixe doit être présent
        ->middleware('api')
        ->namespace($this->namespace)
        ->group(base_path('routes/api.php'));
}