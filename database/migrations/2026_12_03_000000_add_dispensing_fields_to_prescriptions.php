<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->timestamp('dispensed_at')->nullable()->index();
            $table->foreignId('dispensed_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('prescription_items', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dispensed_by');
            $table->dropIndex(['dispensed_at']);
            $table->dropColumn('dispensed_at');
        });
    }
};
