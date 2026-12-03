<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    /**
     * Redirect to the provider's OAuth page.
     */
    public function redirect(string $provider)
    {
        $this->validateProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle the provider callback, find or create user, log in.
     */
    public function callback(Request $request, string $provider)
    {
        $this->validateProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Social login failed. Please try again.']);
        }

        $email = $socialUser->getEmail();
        if (! $socialUser->getId() || ! $email || ($socialUser->getRaw()['email_verified'] ?? false) !== true) {
            return redirect()->route('login')->withErrors(['social' => 'Google must provide a verified email address.']);
        }

        $email = Str::lower($email);

        // Find existing user by provider_id or email
        $user = User::where('provider', $provider)
                    ->where('provider_id', $socialUser->getId())
                    ->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                if (! $user->isPatient() || ($user->provider && $user->provider_id)) {
                    return redirect()->route('login')->withErrors(['social' => 'Sign in with your existing account credentials.']);
                }

                // Link the social account to the existing email user
                $user->update([
                    'provider'    => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar'      => $socialUser->getAvatar(),
                ]);
            } else {
                if (ClinicSetting::getValue('allow_patient_registration', '1') === '0') {
                    return redirect()->route('login')->withErrors(['social' => 'Online patient registration is currently disabled.']);
                }

                // Create a brand-new user
                $user = User::create([
                    'name'        => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                    'email'       => $email,
                    'role'        => 'patient',
                    'email_verified_at' => now(),
                    'password'    => bcrypt(Str::random(32)),
                    'provider'    => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar'      => $socialUser->getAvatar(),
                ]);
            }
        }

        Auth::login($user, remember: true);

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return $user->isPatient()
            ? redirect()->intended(route($user->portalRoute()))
            : redirect()->route($user->portalRoute());
    }

    /**
     * Only allow configured providers.
     */
    protected function validateProvider(string $provider): void
    {
        $allowed = ['google'];   // extend: 'facebook', 'github', etc.

        abort_if(! in_array($provider, $allowed), 404);
    }
}
