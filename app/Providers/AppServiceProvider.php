<?php

namespace App\Providers;

use App\Models\Concert;
use App\Models\Order;
use App\Models\ScannerAccessCode;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\ConcertPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ScannerAccessCodePolicy;
use App\Policies\TicketPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;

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
        Gate::policy(Concert::class, ConcertPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(ScannerAccessCode::class, ScannerAccessCodePolicy::class);

        Gate::define('access-admin', fn (User $user): bool => $user->hasRole('admin'));
        Gate::define('access-organizer', fn (User $user): bool => $user->hasRole('organizer'));
        Gate::define('access-customer', fn (User $user): bool => $user->hasRole('customer'));
        Gate::define('access-scanner', fn (User $user): bool => $user->hasRole('scanner') && (bool) $user->is_active);
        Gate::define('purchase-ticket', fn (User $user): bool => $user->hasRole('customer'));
        Gate::define('validate-ticket', fn (User $user): bool => $user->hasRole('organizer') || ($user->hasRole('scanner') && (bool) $user->is_active));

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(
                Str::transliterate(Str::lower($request->string('email')->toString()) . '|' . $request->ip())
            );
        });

        RateLimiter::for('scanner-login', function (Request $request) {
            return Limit::perMinute(5)->by(
                Str::transliterate(Str::lower($request->string('identifier')->toString()) . '|' . $request->ip())
            );
        });

        RateLimiter::for('scanner-validate', function (Request $request) {
            return Limit::perMinute(60)->by(($request->user()?->id ?? 'guest') . '|' . $request->ip());
        });

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
