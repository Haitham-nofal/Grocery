<?php

namespace App\Providers;

use App\Contracts\Products\ProductRepositoryInterface;
use App\Repositories\Products\ProductRepository;
use App\Contracts\Categories\CategoryRepositoryInterface;
use App\Events\UserRegistered;
use App\Listeners\CreateDefaultSetting;
use App\Repositories\Categories\CategoryRepository;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\Product; //
use App\Observers\ProductObserver;
use App\Repositories\Products\ProductRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, string $ability): ?bool {
            return $user->hasRole('admin') ? true : null;
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?? '0.0.0.0');
        });

        RateLimiter::for('register-verify', function (Request $request): Limit {
            return Limit::perMinute(5)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('register-resend', function (Request $request): Limit {
            return Limit::perMinute(3)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by($this->limiterKey($request, 'email'));
        });

        RateLimiter::for('login-otp-send', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?? '0.0.0.0');
        });

        RateLimiter::for('login-otp-verify', function (Request $request): Limit {
            return Limit::perMinute(5)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('mfa-otp', function (Request $request): Limit {
            return Limit::perMinute(5)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('mfa-fallback', function (Request $request): Limit {
            return Limit::perMinute(3)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('password-forgot', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?? '0.0.0.0');
        });

        RateLimiter::for('password-resend', function (Request $request): Limit {
            return Limit::perMinute(3)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('password-verify', function (Request $request): Limit {
            return Limit::perMinute(5)->by($this->limiterKey($request, 'challenge_id'));
        });

        RateLimiter::for('password-reset', function (Request $request): Limit {
            return Limit::perMinute(5)->by($this->limiterKey($request, 'challenge_id'));
        });

        Product::observe(ProductObserver::class);

          Event::listen(
        UserRegistered::class,
        CreateDefaultSetting::class
    );

    }

    private function limiterKey(Request $request, string $input): string
    {
        $value = $request->input($input);

        $identifier = is_string($value)
            ? Str::transliterate(Str::lower(trim($value)))
            : '';

        return $identifier.'|'.($request->ip() ?? '0.0.0.0');
    }
}
