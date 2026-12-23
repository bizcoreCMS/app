<?php

namespace App\Providers;

use App\Models\User;
use App\Models\PublicPage;
use App\Services\AdminAuditLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;
use Laravel\Fortify\Events\RecoveryCodeReplaced;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationFailed;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::before(function (User $user, string $ability): ?bool {
            return str_starts_with($ability, 'admin.')
                ? $user->hasPermissionTo($ability)
                : null;
        });

        View::composer(
            ['components.public-navigation', 'components.public-footer'],
            function (ViewInstance $view): void {
                $view->with(
                    'publishedPublicPages',
                    PublicPage::query()
                        ->whereNotNull('published_at')
                        ->orderBy('published_navigation_order')
                        ->get(),
                );
            },
        );

        Event::listen(Login::class, function (Login $event): void {
            if ($event->guard === 'admin' && $event->user instanceof User) {
                app(AdminAuditLogger::class)->record($event->user, 'admin.auth.login', $event->user);
            }
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->guard === 'admin' && $event->user instanceof User) {
                app(AdminAuditLogger::class)->record($event->user, 'admin.auth.logout', $event->user);
            }
        });

        Event::listen(Failed::class, function (Failed $event): void {
            if ($event->guard === 'admin') {
                $subject = $event->user instanceof User ? $event->user : null;

                app(AdminAuditLogger::class)->record(null, 'admin.auth.failed', $subject);
            }
        });

        Event::listen(TwoFactorAuthenticationChallenged::class, function (TwoFactorAuthenticationChallenged $event): void {
            app(AdminAuditLogger::class)->record($event->user, 'admin.auth.two_factor_challenged', $event->user);
        });

        Event::listen(TwoFactorAuthenticationEnabled::class, function (TwoFactorAuthenticationEnabled $event): void {
            app(AdminAuditLogger::class)->record($event->user, 'admin.two_factor.enabled', $event->user);
        });

        Event::listen(TwoFactorAuthenticationConfirmed::class, function (TwoFactorAuthenticationConfirmed $event): void {
            app(AdminAuditLogger::class)->record($event->user, 'admin.two_factor.confirmed', $event->user);
        });

        Event::listen(TwoFactorAuthenticationDisabled::class, function (TwoFactorAuthenticationDisabled $event): void {
            app(AdminAuditLogger::class)->record($event->user, 'admin.two_factor.disabled', $event->user);
        });

        Event::listen(TwoFactorAuthenticationFailed::class, function (TwoFactorAuthenticationFailed $event): void {
            app(AdminAuditLogger::class)->record($event->user, 'admin.auth.two_factor_failed', $event->user);
        });

        Event::listen(RecoveryCodeReplaced::class, function (RecoveryCodeReplaced $event): void {
            if ($event->user instanceof User) {
                app(AdminAuditLogger::class)->record($event->user, 'admin.two_factor.recovery_code_used', $event->user);
            }
        });

        Event::listen(RecoveryCodesGenerated::class, function (RecoveryCodesGenerated $event): void {
            app(AdminAuditLogger::class)->record($event->user, 'admin.two_factor.recovery_codes_regenerated', $event->user);
        });
    }
}
