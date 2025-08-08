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
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('certificate');
            $table->string('instructor_img');
            $table->string('phone_number');
            $table->json('quran_memorized_parts');
            $table->json('quran_passed_parts')->nullable();
            $table->json('religious_qualifications')->nullable();
            $table->string('address');
            $table->date('birth_date');
            $table->string('role');
            $table->string('reset_otp');
            $table->string('otp_expires_at');
            $table->string('otp_verified_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
