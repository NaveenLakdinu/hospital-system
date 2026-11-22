<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('MediCare24');
        $response->assertSee('Forgot Password?');
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/forgot-password', ['email' => $user->email]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, CustomResetPasswordNotification::class);
    }

    public function test_reset_password_link_dispatches_with_normalized_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'doctor@familycare.lk',
        ]);

        $response = $this->post('/forgot-password', ['email' => '  DOCTOR@FAMILYCARE.LK  ']);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, CustomResetPasswordNotification::class);
    }

    public function test_reset_password_link_requires_valid_email(): void
    {
        Notification::fake();

        $response = $this->post('/forgot-password', ['email' => '']);
        $response->assertSessionHasErrors('email');

        $invalidResponse = $this->post('/forgot-password', ['email' => 'not-an-email']);
        $invalidResponse->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);
            $response->assertSee('MediCare24');
            $response->assertSee('Set New Password');

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
