<?php

namespace Tests\Unit;

use App\Models\User;
use App\Notifications\CustomResetPasswordNotification;
use Tests\TestCase;

class CustomResetPasswordNotificationTest extends TestCase
{
    public function test_custom_reset_password_notification_contains_branding_and_valid_url(): void
    {
        $token = 'test-token-abcdef123456';
        $user = new User([
            'name' => 'Dr. Perera',
            'email' => 'dr.perera@familycare.lk',
        ]);

        $notification = new CustomResetPasswordNotification($token);
        $mail = $notification->toMail($user);

        // Subject check
        $this->assertEquals('Reset Your MediCare24 Password', $mail->subject);

        // Render mail HTML
        $rendered = $mail->render();

        // Branding checks
        $this->assertStringContainsString('MediCare24', $rendered);
        $this->assertStringContainsString('Family Care Medical Center', $rendered);
        $this->assertStringContainsString('Dr. Perera', $rendered);
        $this->assertStringContainsString('Reset Password', $rendered);
        $this->assertStringContainsString('60 minutes', $rendered);

        // Token & email check in generated URL
        $this->assertStringContainsString($token, $rendered);
        $this->assertStringContainsString(urlencode('dr.perera@familycare.lk'), $rendered);
    }

    public function test_reset_url_generates_absolute_url_with_token_and_email(): void
    {
        $token = 'sample-test-token-789';
        $user = new User([
            'name' => 'Dr. Perera',
            'email' => 'dr.perera@familycare.lk',
        ]);

        $notification = new CustomResetPasswordNotification($token);
        $url = $notification->resetUrl($user);

        $this->assertStringStartsWith('http', $url);
        $this->assertStringContainsString('/reset-password/'.$token, $url);
        $this->assertStringContainsString('email='.urlencode('dr.perera@familycare.lk'), $url);
    }

    public function test_html_and_plain_text_views_render_cleanly_without_errors(): void
    {
        $token = 'view-render-token-456';
        $user = new User([
            'name' => 'Nurse Kamal',
            'email' => 'kamal@familycare.lk',
        ]);

        $notification = new CustomResetPasswordNotification($token);
        $mail = $notification->toMail($user);

        // 1. Verify HTML rendering
        $htmlOutput = (string) $mail->render();
        $this->assertNotEmpty($htmlOutput);
        $this->assertStringContainsString('Nurse Kamal', $htmlOutput);
        $this->assertStringContainsString('/reset-password/'.$token, $htmlOutput);

        // 2. Verify plain-text view rendering
        $textView = is_array($mail->view) ? ($mail->view['text'] ?? null) : null;
        $this->assertEquals('emails.password-reset-text', $textView);
        $textOutput = view($textView, $mail->viewData)->render();
        $this->assertNotEmpty($textOutput);
        $this->assertStringContainsString('Nurse Kamal', $textOutput);
        $this->assertStringContainsString('/reset-password/'.$token, $textOutput);
        $this->assertStringContainsString('This password reset link will expire in 60 minutes.', $textOutput);
    }
}
