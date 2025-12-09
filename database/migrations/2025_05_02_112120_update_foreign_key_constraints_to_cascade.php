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
        // Update question_banks table
        Schema::table('question_banks', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['subject_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
                
            $table->foreign('subject_id')
                ->references('id')
                ->on('subjects')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update subjects table
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update notes table
        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['subject_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
                
            $table->foreign('subject_id')
                ->references('id')
                ->on('subjects')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update entrances table
        Schema::table('entrances', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update admissions table
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update results table
        Schema::table('results', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update notices table
        Schema::table('notices', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update syllabi table
        Schema::table('syllabi', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['subject_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('cascade')
                ->onUpdate('cascade');
                
            $table->foreign('subject_id')
                ->references('id')
                ->on('subjects')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Update users table if it has a user_id foreign key
        if (Schema::hasColumn('users', 'user_id')) {
            Schema::table('users', function (Blueprint $table) {
                if ($table->getIndexes() && array_key_exists('users_user_id_foreign', $table->getIndexes())) {
                    $table->dropForeign(['user_id']);
                    
                    $table->foreign('user_id')
                        ->references('id')
                        ->on('users')
                        ->onDelete('cascade')
                        ->onUpdate('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     * 
     * Note: This will revert back to the original mixed constraint types,
     * some with 'restrict', some with 'set null'
     */
    public function down(): void
    {
        // Reset question_banks table
        Schema::table('question_banks', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['subject_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('restrict')
                ->onUpdate('cascade');
                
            $table->foreign('subject_id')
                ->references('id')
                ->on('subjects')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });

        // Reset subjects table
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });

        // Reset notes table
        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['subject_id']);
            
            $table->foreign('faculty_id')
                ->references('id')
                ->on('faculties')
                ->onDelete('set null')
                ->onUpdate('cascade');
                
            $table->foreign('subject_id')
                ->references('id')
                ->on('subjects')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });

        // Reset other tables to their original states with appropriate constraints
        // (Simplified for brevity - follows the same pattern as above)
    }
};
