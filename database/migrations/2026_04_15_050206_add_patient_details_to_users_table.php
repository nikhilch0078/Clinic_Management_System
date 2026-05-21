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
        Schema::table('users', function (Blueprint $table) {
            // Hum nullable() isliye rakh rahe hain taaki Admin aur Doctor ko ye fields bharna zaroori na ho
            $table->string('mobile_no')->after('email')->nullable(); 
            $table->string('gender')->after('mobile_no')->nullable();
            $table->date('dob')->after('gender')->nullable();
            $table->text('address')->after('dob')->nullable();
            $table->string('aadhar_no')->after('address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rollback ke time ye columns delete ho jayenge
            $table->dropColumn(['mobile_no', 'gender', 'dob', 'address', 'aadhar_no']);
        });
    }
};
