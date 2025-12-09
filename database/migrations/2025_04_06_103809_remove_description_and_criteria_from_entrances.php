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
        Schema::table('entrances', function (Blueprint $table) {
            $table->dropColumn(['description', 'eligibility_criteria', 'exam_centers', 'syllabus']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entrances', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->text('eligibility_criteria')->nullable();
            $table->text('exam_centers')->nullable();
            $table->text('syllabus')->nullable();
        });
    }
};
