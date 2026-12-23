<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\PublicPage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PublicAuthController extends Controller
{
    public function login(): View
    {
        return view('public.auth.login', $this->authViewData('Sign in'));
    }

    public function register(): View
    {
        $legalPages = PublicPage::query()
            ->whereIn('slug', ['terms', 'privacy-policy'])
            ->whereNotNull('published_at')
            ->whereNotNull('legal_reviewed_at')
            ->get()
            ->keyBy('slug');

        return view('public.auth.register', [
            ...$this->authViewData('Create your BIZCORE account'),
            'registrationEnabled' => $legalPages->count() === 2,
            'termsUrl' => $legalPages->has('terms') ? $legalPages['terms']->publicUrl() : null,
            'privacyUrl' => $legalPages->has('privacy-policy') ? $legalPages['privacy-policy']->publicUrl() : null,
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = Str::lower($credentials['email']);

        if (! Auth::guard('web')->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'The email address or password is incorrect.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('public.home'))
            ->with('status', 'You are signed in.');
    }

    public function createAccount(Request $request): RedirectResponse
    {
        if (! $this->registrationEnabled()) {
            throw ValidationException::withMessages([
                'registration' => 'Registration is paused until the owner reviews and publishes the Terms and Privacy Policy.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
        ]);
        $trialPlan = MembershipPlan::query()
            ->where('code', 'free-trial')
            ->where('is_available', true)
            ->firstOrFail();

        $now = now();
        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'password' => $validated['password'],
        ]);
        $user->forceFill([
            'membership_plan_id' => $trialPlan->getKey(),
            'membership_status' => 'trialing',
            'trial_started_at' => $now,
            'trial_ends_at' => $now->copy()->addDays(30),
            'terms_accepted_at' => $now,
            'privacy_accepted_at' => $now,
        ])->save();

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('public.home')
            ->with('status', 'Your 30-day free trial is active until '.$user->trial_ends_at->toDateString().'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.home')->with('status', 'You are signed out.');
    }

    private function registrationEnabled(): bool
    {
        return PublicPage::query()
            ->whereIn('slug', ['terms', 'privacy-policy'])
            ->whereNotNull('published_at')
            ->whereNotNull('legal_reviewed_at')
            ->count() === 2;
    }

    /**
     * @return array{metaTitle: string, metaDescription: string, canonicalUrl: string, openGraphType: string}
     */
    private function authViewData(string $title): array
    {
        return [
            'metaTitle' => $title.' | BIZCORE',
            'metaDescription' => 'Sign in to or create a BIZCORE account.',
            'canonicalUrl' => request()->url(),
            'openGraphType' => 'website',
        ];
    }
}
