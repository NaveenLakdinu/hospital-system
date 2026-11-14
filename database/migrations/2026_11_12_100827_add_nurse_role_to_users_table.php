<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY COLUMN role
                ENUM('admin', 'doctor', 'nurse', 'pharmacist', 'patient')
                NOT NULL
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY COLUMN role
                ENUM('admin', 'doctor', 'pharmacist', 'patient')
                NOT NULL
            ");
        }
    }
};