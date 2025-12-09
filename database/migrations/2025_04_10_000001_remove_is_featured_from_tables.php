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
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('question_banks', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('syllabi', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('entrances', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('notices', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('question_banks', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('results', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('syllabi', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('entrances', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
        });
    }
};