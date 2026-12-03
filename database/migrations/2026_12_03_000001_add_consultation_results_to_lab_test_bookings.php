<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_test_bookings', function (Blueprint $table) {
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->text('result')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lab_test_bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('consultation_id');
            $table->dropColumn('result');
        });
    }
};
