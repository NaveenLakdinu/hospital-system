<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        return match ($user->role) {
            'admin'      => Route::has('admin.dashboard') ? redirect()->route('admin.dashboard') : redirect()->route('home'),
            'doctor'     => Route::has('doctor.dashboard') ? redirect()->route('doctor.dashboard') : redirect()->route('home'),
            'nurse'      => Route::has('nurse.profile')
                ? redirect()->route('nurse.profile')
                : (Route::has('nurse.dashboard') ? redirect()->route('nurse.dashboard') : redirect()->route('home')),
            'pharmacist' => Route::has('pharmacist.dashboard')
                ? redirect()->route('pharmacist.dashboard')
                : (Route::has('pharmacy.dashboard') ? redirect()->route('pharmacy.dashboard') : redirect()->route('home')),
            default      => redirect()->route('home'),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
