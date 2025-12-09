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
        Schema::create('entrances', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('institution');
            $table->foreignId('faculty_id')
                ->nullable()
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('set null');
            $table->date('exam_date');
            $table->date('application_deadline');
            $table->decimal('exam_fee', 10, 2)->nullable();
            $table->string('website')->nullable();
            $table->string('attachment')->nullable();
            $table->text('description')->nullable();
            $table->text('eligibility_criteria')->nullable();
            $table->text('exam_centers')->nullable();
            $table->text('syllabus')->nullable();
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
        Schema::dropIfExists('entrances');
    }
}; 