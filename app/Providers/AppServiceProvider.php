<?php

namespace App\Providers;

use App\View\Composers\AdminLayoutComposer;
use App\View\Composers\SiteLayoutComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Catch N+1 queries and silently discarded attributes during development.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Admin password policy (used by admin:create and the password form).
        Password::defaults(fn () => Password::min(12)->letters()->mixedCase()->numbers()->symbols());

        Paginator::defaultView('vendor.pagination.dw');

        $this->configureRateLimiting();

        View::composer('components.layouts.admin', AdminLayoutComposer::class);
        View::composer(['components.layouts.site', 'site.*'], SiteLayoutComposer::class);
    }

    private function configureRateLimiting(): void
    {
        // Per-IP cap on login requests (the per-account lockout lives in LoginRequest).
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        // Contact form: a few messages per IP, then a cool-down.
        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(2)->by($request->ip()),
            Limit::perHour(6)->by($request->ip()),
        ]);
    }
}
