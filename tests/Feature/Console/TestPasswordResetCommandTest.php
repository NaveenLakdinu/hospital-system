<?php

namespace Tests\Feature\Console;

use App\Models\User;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Console\Command;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TestPasswordResetCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_test_reset_command_succeeds_for_existing_user(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Dr. Diagnostic Test',
            'email' => 'diag.doctor@familycare.lk',
            'role' => 'doctor',
        ]);

        $this->artisan('auth:test-reset diag.doctor@familycare.lk')
            ->expectsOutputToContain('--- FR-03 Password Reset Diagnostic ---')
            ->expectsOutputToContain('User found: Dr. Diagnostic Test')
            ->expectsOutputToContain('Reset notification dispatched successfully.')
            ->expectsOutputToContain('Password Reset Link:')
            ->assertExitCode(Command::SUCCESS);

        Notification::assertSentTo($user, CustomResetPasswordNotification::class);
    }

    public function test_auth_test_reset_command_fails_for_nonexistent_user(): void
    {
        Notification::fake();

        $this->artisan('auth:test-reset nonexistent@familycare.lk')
            ->expectsOutputToContain('--- FR-03 Password Reset Diagnostic ---')
            ->expectsOutputToContain('User with email [nonexistent@familycare.lk] not found in database.')
            ->assertExitCode(Command::FAILURE);

        Notification::assertNothingSent();
    }
}
