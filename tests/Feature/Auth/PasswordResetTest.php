<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
        $response->assertDontSee('Local Dev Mode');
    }

    public function test_forgot_password_page_does_not_display_local_dev_mode_banner(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertDontSee('Local Dev Mode');
        $response->assertDontSee('storage/logs/laravel.log');
    }

    public function test_throttled_password_reset_request_displays_clean_error_without_duplicates(): void
    {
        $user = User::factory()->create([
            'email' => 'doctor@familycare.lk',
        ]);

        // First request succeeds
        $firstResponse = $this->post('/forgot-password', ['email' => $user->email]);
        $firstResponse->assertSessionHas('status');

        // Immediate second request is throttled
        $secondResponse = $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email]);
        $secondResponse->assertRedirect('/forgot-password');
        $secondResponse->assertSessionHasErrors('email');

        // Follow redirect to inspect rendered HTML
        $pageResponse = $this->get('/forgot-password');
        $pageResponse->assertStatus(200);

        // Verify the throttle message appears cleanly
        $pageResponse->assertSee('A reset link was just sent. Please wait 60 seconds before requesting another.');

        // Verify it appears only once, without duplicate banners
        $content = $pageResponse->getContent();
        $occurrences = substr_count($content, 'A reset link was just sent. Please wait 60 seconds before requesting another.');
        $this->assertSame(1, $occurrences, 'Throttle error message should only appear once on the page.');
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/forgot-password', ['email' => $user->email]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, CustomResetPasswordNotification::class);
    }

    public function test_case_insensitive_and_trimmed_email_reset_request(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'patient@familycare.com',
        ]);

        $response = $this->post('/forgot-password', [
            'email' => '  Patient@FamilyCare.com ',
        ]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, CustomResetPasswordNotification::class);
    }

    public function test_password_reset_notification_dispatches_synchronously(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/forgot-password', ['email' => $user->email]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, CustomResetPasswordNotification::class, function ($notification) {
            $this->assertNotInstanceOf(\Illuminate\Contracts\Queue\ShouldQueue::class, $notification);

            return true;
        });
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

        Notification::assertSentTo($user, CustomResetPasswordNotification::class, function ($notification) {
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

        Notification::assertSentTo($user, CustomResetPasswordNotification::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'MediCare123',
                'password_confirmation' => 'MediCare123',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            $this->assertTrue(Hash::check('MediCare123', $user->fresh()->password));

            return true;
        });
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/reset-password', [
            'token' => 'invalid-token-string',
            'email' => $user->email,
            'password' => 'MediCare123',
            'password_confirmation' => 'MediCare123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_password_reset_fails_with_weak_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, CustomResetPasswordNotification::class, function ($notification) use ($user) {
            // Fails min 8 characters
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'Med1',
                'password_confirmation' => 'Med1',
            ]);
            $response->assertSessionHasErrors('password');

            // Fails mixed case (all lowercase)
            $responseMixed = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'medicare123',
                'password_confirmation' => 'medicare123',
            ]);
            $responseMixed->assertSessionHasErrors('password');

            // Fails numbers
            $responseNum = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'MediCareSecret',
                'password_confirmation' => 'MediCareSecret',
            ]);
            $responseNum->assertSessionHasErrors('password');

            return true;
        });
    }

    public function test_password_reset_fails_with_mismatched_confirmation(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, CustomResetPasswordNotification::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'MediCare123',
                'password_confirmation' => 'Different123',
            ]);

            $response->assertSessionHasErrors('password');

            return true;
        });
    }

    public function test_user_can_request_reset_link_reset_password_and_login_successfully(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'doctor@familycare.lk',
            'password' => Hash::make('OldPassword123'),
        ]);

        $response = $this->post('/forgot-password', [
            'email' => 'doctor@familycare.lk',
        ]);
        $response->assertSessionHas('status');

        $resetToken = null;
        Notification::assertSentTo($user, CustomResetPasswordNotification::class, function ($notification) use (&$resetToken) {
            $resetToken = $notification->token;

            return true;
        });

        $this->assertNotNull($resetToken);

        $resetResponse = $this->post('/reset-password', [
            'token' => $resetToken,
            'email' => 'doctor@familycare.lk',
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ]);

        $resetResponse->assertSessionHasNoErrors();
        $resetResponse->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('NewStrongPass123', $user->fresh()->password));

        $loginResponse = $this->post('/login', [
            'email' => 'doctor@familycare.lk',
            'password' => 'NewStrongPass123',
        ]);

        $this->assertAuthenticatedAs($user);
    }
}
