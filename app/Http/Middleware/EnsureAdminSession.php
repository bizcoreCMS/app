<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSession
{
    private const SESSION_IDLE_TIMEOUT_SECONDS = 900;

    private const TWO_FACTOR_CHALLENGE_TIMEOUT_SECONDS = 300;

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('login.store')) {
            $request->merge(['remember' => false]);
        }

        if ($request->routeIs('two-factor.login*') && ! $this->validateChallenge($request)) {
            return $this->endSession($request);
        }

        $guard = Auth::guard('admin');
        if (! $guard->check()) {
            return $next($request);
        }

        $user = $guard->user();
        if (! $user instanceof User ||
            $user->admin_suspended_at !== null ||
            ! $user->hasPermissionTo('admin.access')) {
            return $this->endSession($request);
        }

        $lastActivity = $request->session()->get('admin.last_activity_at');
        if ($lastActivity !== null &&
            now()->timestamp - (int) $lastActivity >= self::SESSION_IDLE_TIMEOUT_SECONDS) {
            return $this->endSession($request, 'Your administrator session expired. Please sign in again.');
        }

        $request->session()->put('admin.last_activity_at', now()->timestamp);
        $request->session()->forget('admin.challenge_started_at');

        if (! $user->hasEnabledTwoFactorAuthentication() && ! $this->isTwoFactorSetupRoute($request)) {
            return redirect()->route('admin.two-factor.setup');
        }

        return $next($request);
    }

    private function validateChallenge(Request $request): bool
    {
        $userId = $request->session()->get('login.id');
        if ($userId === null) {
            return true;
        }

        $user = User::query()->find($userId);
        if (! $user instanceof User ||
            $user->admin_suspended_at !== null ||
            ! $user->hasPermissionTo('admin.access') ||
            ! $user->hasEnabledTwoFactorAuthentication()) {
            $this->forgetChallenge($request);

            return false;
        }

        $startedAt = $request->session()->get('admin.challenge_started_at');
        if ($startedAt !== null &&
            now()->timestamp - (int) $startedAt >= self::TWO_FACTOR_CHALLENGE_TIMEOUT_SECONDS) {
            $this->forgetChallenge($request);

            return false;
        }

        $request->session()->put('admin.challenge_started_at', $startedAt ?? now()->timestamp);

        return true;
    }

    private function isTwoFactorSetupRoute(Request $request): bool
    {
        return $request->routeIs(
            'admin.two-factor.setup',
            'password.confirm',
            'password.confirm.store',
            'password.confirmation',
            'two-factor.enable',
            'two-factor.confirm',
            'two-factor.disable',
            'two-factor.qr-code',
            'two-factor.secret-key',
            'two-factor.recovery-codes',
            'two-factor.regenerate-recovery-codes',
        );
    }

    private function forgetChallenge(Request $request): void
    {
        $request->session()->forget([
            'login.id',
            'login.remember',
            'admin.challenge_started_at',
        ]);
    }

    private function endSession(Request $request, ?string $message = null): Response
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $redirect = redirect()->route('login');

        return $message === null ? $redirect : $redirect->with('status', $message);
    }
}
