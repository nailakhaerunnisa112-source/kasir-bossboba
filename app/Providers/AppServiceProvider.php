<?php

namespace App\Providers;

use App\Services\Supabase;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Supabase::class);
    }

    public function boot(): void
    {
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(8)->by(strtolower((string) $r->input('email')).'|'.$r->ip())
            ->response(fn () => back()->withInput($r->only('email'))->with('error', 'Terlalu banyak percobaan. Tunggu 1 menit.')));
    }
}
