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
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('university');
            $table->foreignId('faculty_id')
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('restrict'); // Using restrict instead of cascade to prevent accidental data loss
            $table->foreignId('subject_id')
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('restrict'); // Using restrict instead of cascade to prevent accidental data loss
            $table->string('exam_type');
            $table->string('exam_year');
            $table->string('semester');
            $table->text('description')->nullable();
            $table->string('document')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_banks');
    }
}; 