<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('register', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
        ]);

        RateLimiter::for('verify-otp', fn (Request $request) => [
            Limit::perMinute(5)->by('email:'.mb_strtolower((string) $request->input('email'))),
            Limit::perMinute(20)->by('ip:'.$request->ip()),
        ]);

        RateLimiter::for('resend-otp', fn (Request $request) => [
            Limit::perHour(5)->by('email:'.mb_strtolower((string) $request->input('email'))),
            Limit::perHour(15)->by('ip:'.$request->ip()),
        ]);
    }
}
