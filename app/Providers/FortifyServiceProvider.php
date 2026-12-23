<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Fortify::loginView(fn () => view('admin.auth.login'));
        Fortify::twoFactorChallengeView(fn () => view('admin.auth.two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => view('admin.auth.confirm-password'));
        Fortify::authenticateUsing(function (Request $request): ?User {
            $email = Str::lower((string) $request->input('email'));
            $user = User::query()->where('email', $email)->first();
            $password = $request->input('password');

            static $dummyHash;
            $dummyHash ??= Hash::make(Str::random(64));

            $passwordMatches = Hash::check(
                is_string($password) ? $password : '',
                $user?->getAuthPassword() ?? $dummyHash,
            );

            if (! $passwordMatches ||
                ! $user ||
                $user->admin_suspended_at !== null ||
                ! $user->hasPermissionTo('admin.access')) {
                return null;
            }

            return $user;
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(app(LoginRateLimiter::class)->throttleKeyFor($request));
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('member-login', function (Request $request) {
            return Limit::perMinute(5)->by(
                Str::lower((string) $request->input('email')).'|'.$request->ip(),
            );
        });

        RateLimiter::for('member-registration', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
