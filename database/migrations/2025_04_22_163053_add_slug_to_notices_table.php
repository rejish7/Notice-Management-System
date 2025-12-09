<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Notice;
use App\Models\Note;
use App\Models\QuestionBank;
use App\Models\Result;
use App\Models\Admission;
use App\Models\Entrance;
use App\Models\Ad;
use App\Models\Subject;
use App\Models\Syllabus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add slug column to notices table
        Schema::table('notices', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to notes table
        Schema::table('notes', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to question_banks table
        Schema::table('question_banks', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to results table
        Schema::table('results', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to admissions table
        Schema::table('admissions', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to entrances table
        Schema::table('entrances', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to ads table
        Schema::table('ads', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Add slug column to subjects table
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('subject_name');
        });

        // Add slug column to syllabi table
        Schema::table('syllabi', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });

        // Generate slugs for existing records
        $this->generateSlugs();
    }

    /**
     * Generate slugs for existing records
     */
    private function generateSlugs(): void
    {
        // Generate slugs for notices
        foreach (Notice::all() as $notice) {
            $notice->slug = $this->createUniqueSlug($notice->title, Notice::class, $notice->id);
            $notice->saveQuietly();
        }

        // Generate slugs for notes
        foreach (Note::all() as $note) {
            $note->slug = $this->createUniqueSlug($note->title, Note::class, $note->id);
            $note->saveQuietly();
        }

        // Generate slugs for question banks
        foreach (QuestionBank::all() as $questionBank) {
            $questionBank->slug = $this->createUniqueSlug($questionBank->title, QuestionBank::class, $questionBank->id);
            $questionBank->saveQuietly();
        }

        // Generate slugs for results
        foreach (Result::all() as $result) {
            $result->slug = $this->createUniqueSlug($result->title, Result::class, $result->id);
            $result->saveQuietly();
        }

        // Generate slugs for admissions
        foreach (Admission::all() as $admission) {
            $admission->slug = $this->createUniqueSlug($admission->title, Admission::class, $admission->id);
            $admission->saveQuietly();
        }

        // Generate slugs for entrances
        foreach (Entrance::all() as $entrance) {
            $entrance->slug = $this->createUniqueSlug($entrance->title, Entrance::class, $entrance->id);
            $entrance->saveQuietly();
        }

        // Generate slugs for ads
        foreach (Ad::all() as $ad) {
            $ad->slug = $this->createUniqueSlug($ad->title, Ad::class, $ad->id);
            $ad->saveQuietly();
        }

        // Generate slugs for subjects
        foreach (Subject::all() as $subject) {
            $subject->slug = $this->createUniqueSlug($subject->subject_name . '-' . $subject->subject_code, Subject::class, $subject->id);
            $subject->saveQuietly();
        }

        // Generate slugs for syllabi
        foreach (Syllabus::all() as $syllabus) {
            $subject = $syllabus->subject;
            $title = $subject ? $subject->subject_name . ' ' . $syllabus->semester . ' ' . $syllabus->academic_year : 'syllabus-' . $syllabus->id;
            $syllabus->slug = $this->createUniqueSlug($title, Syllabus::class, $syllabus->id);
            $syllabus->saveQuietly();
        }
    }

    /**
     * Create a unique slug for a model
     */
    private function createUniqueSlug(string $title, string $model, int $id): string
    {
        $slug = Str::slug($title);
        $count = 1;
        $originalSlug = $slug;
        
        while ($model::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        
        return $slug;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove slug column from notices table
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from notes table
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from question_banks table
        Schema::table('question_banks', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from results table
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from admissions table
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from entrances table
        Schema::table('entrances', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from ads table
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from subjects table
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Remove slug column from syllabi table
        Schema::table('syllabi', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
