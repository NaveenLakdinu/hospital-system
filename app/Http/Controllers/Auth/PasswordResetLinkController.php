<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $email = strtolower(trim((string) $request->input('email')));
        $request->merge([
            'email' => $email,
        ]);

        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Please provide the email address associated with your MediCare24 account.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            ['email' => $email]
        );

        if ($status === Password::RESET_LINK_SENT) {
            Log::info("Password reset link sent successfully to [{$email}].");

            return back()->with('status', __($status));
        }

        $errorMessage = $status === Password::RESET_THROTTLED
            ? 'A reset link was just sent. Please wait 60 seconds before requesting another.'
            : __($status);

        Log::warning("Password reset link request failed for [{$email}]. Status: [{$status}]");

        return back()->withInput(['email' => $email])
            ->withErrors(['email' => $errorMessage]);
    }
}
