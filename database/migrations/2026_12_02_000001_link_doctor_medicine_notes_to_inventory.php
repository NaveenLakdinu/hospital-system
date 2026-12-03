<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_medicine_notes', function (Blueprint $table) {
            $table->foreignId('medicine_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('doctor_medicine_notes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('medicine_id');
        });
    }
};
