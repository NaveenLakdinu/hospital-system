<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Throwable;

class TestPasswordResetCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:test-reset {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose FR-03 password reset delivery and generate a test reset link for a user';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        $this->info('--- FR-03 Password Reset Diagnostic ---');

        $this->table(
            ['Configuration Key', 'Configured Value'],
            [
                ['APP_URL', config('app.url')],
                ['MAIL_MAILER', config('mail.default')],
                ['QUEUE_CONNECTION', config('queue.default')],
                ['LOG_CHANNEL', config('logging.default')],
            ]
        );

        $mailer = config('mail.default');
        if ($mailer === 'smtp') {
            $this->comment("Active Mailer: [smtp] — Attempting real email delivery via ".config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port'));
        } elseif ($mailer === 'log') {
            $this->comment('Active Mailer: [log] — Email content will be written to storage/logs/laravel.log');
        } else {
            $this->comment("Active Mailer: [{$mailer}]");
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User with email [{$email}] not found in database.");

            return self::FAILURE;
        }

        $this->info("User found: {$user->name} (Role: {$user->role}, ID: {$user->id})");

        $token = Password::broker()->createToken($user);

        try {
            $user->sendPasswordResetNotification($token);
            $this->info('Reset notification dispatched successfully.');
        } catch (TransportExceptionInterface $e) {
            $this->error('Failed to dispatch reset notification via SMTP: '.$e->getMessage());
            $this->warn('Tip: If using Gmail SMTP, verify MAIL_USERNAME, 16-character App Password in MAIL_PASSWORD, and MAIL_PORT=587 in .env.');

            return self::FAILURE;
        } catch (Throwable $e) {
            $this->error('Failed to dispatch reset notification: '.$e->getMessage());

            return self::FAILURE;
        }

        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $user->getEmailForPasswordReset(),
        ], false));

        $this->info("Reset token generated: {$token}");
        $this->line('');
        $this->info('Password Reset Link:');
        $this->line($resetUrl);

        return self::SUCCESS;
    }
}
