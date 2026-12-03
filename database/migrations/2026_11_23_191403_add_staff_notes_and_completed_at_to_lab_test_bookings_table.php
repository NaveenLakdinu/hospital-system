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
        Schema::table('lab_test_bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('lab_test_bookings', 'staff_notes')) {
                $table->text('staff_notes')->nullable()->after('status');
            }
            if (! Schema::hasColumn('lab_test_bookings', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('staff_notes');
            }
            $table->string('status', 50)->default('Pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lab_test_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('lab_test_bookings', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
            if (Schema::hasColumn('lab_test_bookings', 'staff_notes')) {
                $table->dropColumn('staff_notes');
            }
        });
    }
};
