<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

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

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User with email [{$email}] not found in database.");

            return self::FAILURE;
        }

        $this->info("User found: {$user->name} (Role: {$user->role}, ID: {$user->id})");

        return self::SUCCESS;
    }
}
