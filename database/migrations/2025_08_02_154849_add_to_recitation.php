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
        Schema::table('student_recitation', function (Blueprint $table) {
            $table->string('recitation_per_page')->nullable()->change();
            $table->string('recitation_evaluation')->nullable()->change();
            $table->string('current_juz')->nullable()->change();
            $table->string('current_juz_page')->nullable()->change();
            $table->string('recitation_notes')->nullable()->change();
            $table->string('homework')->nullable()->change();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_recitation', function (Blueprint $table) {
            //
        });
    }
};
