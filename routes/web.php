<?php

use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminTwoFactorController;
use App\Http\Controllers\Admin\PublicContentController;
use App\Http\Controllers\PublicAuthController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicPlanController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('public.home');
Route::get('/plans', [PublicPlanController::class, 'index'])->name('public.plans');
Route::get('/robots.txt', [PublicPageController::class, 'robots'])->name('public.robots');
Route::get('/sitemap.xml', [PublicPageController::class, 'sitemap'])->name('public.sitemap');

Route::middleware('guest:web')->group(function (): void {
    Route::get('/login', [PublicAuthController::class, 'login'])->name('public.login');
    Route::post('/login', [PublicAuthController::class, 'authenticate'])
        ->middleware('throttle:member-login')
        ->name('public.login.store');
    Route::get('/register', [PublicAuthController::class, 'register'])->name('public.register');
    Route::post('/register', [PublicAuthController::class, 'createAccount'])
        ->middleware('throttle:member-registration')
        ->name('public.register.store');
});

Route::post('/logout', [PublicAuthController::class, 'logout'])
    ->middleware('auth:web')
    ->name('public.logout');

Route::middleware(['auth:admin', 'admin.session'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', function () {
            $user = Auth::guard('admin')->user();
            abort_unless($user instanceof User, 403);

            return view('admin.dashboard', [
                'adminRoles' => $user->adminRoles()->orderBy('name')->get(),
            ]);
        })->middleware('can:admin.access')->name('dashboard');

        Route::get('/two-factor/setup', [AdminTwoFactorController::class, 'setup'])
            ->middleware('password.confirm')
            ->name('two-factor.setup');

        Route::get('/roles', [AdminRoleController::class, 'index'])
            ->middleware('can:admin.roles.view')
            ->name('roles.index');

        Route::put('/roles/{role}', [AdminRoleController::class, 'update'])
            ->middleware('can:admin.roles.manage')
            ->name('roles.update');

        Route::post('/users/roles', [AdminRoleController::class, 'syncUserRoles'])
            ->middleware('can:admin.roles.manage')
            ->name('users.roles.sync');

        Route::patch('/users/{user}/suspend', [AdminRoleController::class, 'suspend'])
            ->middleware('can:admin.roles.manage')
            ->name('users.suspend');

        Route::patch('/users/{user}/reinstate', [AdminRoleController::class, 'reinstate'])
            ->middleware('can:admin.roles.manage')
            ->name('users.reinstate');

        Route::prefix('content')
            ->name('content.')
            ->group(function (): void {
                Route::get('/', [PublicContentController::class, 'index'])
                    ->middleware('can:admin.content.view')
                    ->name('index');

                Route::get('/{page}/edit', [PublicContentController::class, 'edit'])
                    ->middleware('can:admin.content.manage')
                    ->name('edit');

                Route::get('/{page}/preview', [PublicContentController::class, 'preview'])
                    ->middleware('can:admin.content.view')
                    ->name('preview');

                Route::put('/{page}', [PublicContentController::class, 'update'])
                    ->middleware('can:admin.content.manage')
                    ->name('update');

                Route::post('/{page}/publish', [PublicContentController::class, 'publish'])
                    ->middleware('can:admin.content.manage')
                    ->name('publish');

                Route::post('/{page}/unpublish', [PublicContentController::class, 'unpublish'])
                    ->middleware('can:admin.content.manage')
                    ->name('unpublish');

                Route::post('/{page}/legal-review', [PublicContentController::class, 'reviewLegal'])
                    ->middleware('can:admin.content.manage')
                    ->name('legal-review');
            });
    });

Route::get('/{slug}', [PublicPageController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('public.pages.show');
