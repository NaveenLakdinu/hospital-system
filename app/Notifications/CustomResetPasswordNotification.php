<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;

/**
 * Custom password reset notification.
 *
 * Intentionally does NOT implement ShouldQueue so password reset emails
 * are dispatched synchronously and never get stuck in the background queue.
 */
class CustomResetPasswordNotification extends ResetPassword
{
    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * The generated reset URL.
     *
     * @var string|null
     */
    public ?string $resetUrl = null;

    /**
     * Create a notification instance.
     *
     * @param  string  $token
     * @return void
     */
    public function __construct(string $token)
    {
        parent::__construct($token);
        $this->token = $token;
    }

    /**
     * Get the reset URL for the given notifiable.
     *
     * @param  mixed  $notifiable
     * @return string
     */
    public function resetUrl($notifiable)
    {
        return url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
    }

    /**
     * Get or generate the reset URL.
     *
     * @param  mixed  $notifiable
     * @return string|null
     */
    public function getResetUrl($notifiable = null): ?string
    {
        if ($this->resetUrl !== null) {
            return $this->resetUrl;
        }

        if ($notifiable !== null) {
            return $this->resetUrl = $this->resetUrl($notifiable);
        }

        return null;
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $this->resetUrl = $this->resetUrl($notifiable);
        $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords', 'users').'.expire', 60);
        $userName = $notifiable->name ?? 'Patient';

        if (config('mail.default') === 'log') {
            Log::info("Password reset link for {$notifiable->getEmailForPasswordReset()}: {$this->resetUrl}");
        }

        $viewData = [
            'url' => $this->resetUrl,
            'user' => $notifiable,
            'userName' => $userName,
            'expireMinutes' => $expireMinutes,
        ];

        return (new MailMessage)
            ->subject('Reset Your MediCare24 Password')
            ->view('emails.password-reset', $viewData)
            ->text('emails.password-reset-text', $viewData);
    }
}
