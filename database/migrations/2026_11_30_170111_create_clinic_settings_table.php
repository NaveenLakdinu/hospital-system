<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The clinic_settings table is owned by the earlier migration.
    }

    public function down(): void
    {
        // Keep the table and its settings when rolling back this duplicate.
    }
};
