<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Fortify\Fortify;

class AdminTwoFactorController extends Controller
{
    public function setup(Request $request): View
    {
        $user = $request->user('admin');
        abort_unless($user instanceof User, 403);

        return view('admin.auth.two-factor-setup', [
            'user' => $user,
            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
            'showRecoveryCodes' => session('status') === Fortify::TWO_FACTOR_AUTHENTICATION_CONFIRMED,
        ]);
    }
}
