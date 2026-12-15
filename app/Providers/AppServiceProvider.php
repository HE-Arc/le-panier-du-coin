<?php

namespace App\Providers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Validation\Rules\Password;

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
        // Dates en français (diffForHumans, translatedFormat, ...)
        Carbon::setLocale(config('app.locale'));

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Politique de mot de passe unique du projet : les controllers
        // l'appliquent via PasswordRule::defaults() (inscription, reset).
        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers());

        RateLimiter::for('global', fn (Request $r) => Limit::perMinute(120)->by($r->user()?->id ?: $r->ip()));
        RateLimiter::for('auth', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('write', fn (Request $r) => Limit::perMinute(30)->by($r->user()?->id ?: $r->ip()));
        RateLimiter::for('message', fn (Request $r) => Limit::perMinute(10)->by($r->user()?->id ?: $r->ip()));

        Blade::directive('money', fn (string $expression) => "<?php echo e(\\App\\Support\\Money::format($expression)); ?>");
        ResetPassword::createUrlUsing(function (User $user, string $token) {
            return route('password.reset', ['token' => $token]);
        });
    }
}
