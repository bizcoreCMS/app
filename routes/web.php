<?php

use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminTwoFactorController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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
    });
