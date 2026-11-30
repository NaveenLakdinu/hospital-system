<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'blood_pressure')) {
                $table->string('blood_pressure')->nullable()->after('reason_for_visit');
            }
            if (!Schema::hasColumn('appointments', 'temperature')) {
                $table->string('temperature')->nullable()->after('blood_pressure');
            }
            if (!Schema::hasColumn('appointments', 'weight')) {
                $table->string('weight')->nullable()->after('temperature');
            }
            if (!Schema::hasColumn('appointments', 'pulse_rate')) {
                $table->string('pulse_rate')->nullable()->after('weight');
            }
            if (!Schema::hasColumn('appointments', 'nurse_notes')) {
                $table->text('nurse_notes')->nullable()->after('pulse_rate');
            }
            if (!Schema::hasColumn('appointments', 'nurse_approved_at')) {
                $table->timestamp('nurse_approved_at')->nullable()->after('nurse_notes');
            }
            if (!Schema::hasColumn('appointments', 'approved_by')) {
                $table->foreignId('approved_by')
                    ->nullable()
                    ->after('nurse_approved_at')
                    ->constrained('users')
                    ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'approved_by')) {
                $table->dropForeign(['approved_by']);
                $table->dropColumn('approved_by');
            }
            $columns = [
                'blood_pressure',
                'temperature',
                'weight',
                'pulse_rate',
                'nurse_notes',
                'nurse_approved_at',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
