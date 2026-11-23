<?php

namespace App\Console\Commands;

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
        return self::SUCCESS;
    }
}
