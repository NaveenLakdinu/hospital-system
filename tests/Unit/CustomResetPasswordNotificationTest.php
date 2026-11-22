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
}
