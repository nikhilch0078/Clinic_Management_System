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
            $table->string('medical_report_path')->nullable()->after('status');
            $table->text('prescription')->nullable()->after('medical_report_path');
            $table->text('doctor_notes')->nullable()->after('prescription');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['medical_report_path', 'prescription', 'doctor_notes']);
        });
    }
};
