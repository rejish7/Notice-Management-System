<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Subject extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subject_name',
        'subject_code',
        'description',
        'faculty_id',
        'semester',
        'credits',
        'status',
        'slug',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'credits' => 'integer',
        'status' => 'boolean',
    ];

    public static $rules = [
        'subject_name' => 'required',
        'subject_code' => 'required|unique:subjects,subject_code',
        'semester' => 'required|in:1,2,3,4',
        'credits' => 'required|integer|min:1',
        'faculty_id' => 'required|exists:faculties,id'
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($subject) {
            if (empty($subject->slug)) {
                $subject->slug = Str::slug($subject->subject_name . '-' . $subject->subject_code);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $subject->slug;
            while (static::where('slug', $subject->slug)->exists()) {
                $subject->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($subject) {
            if (($subject->isDirty('subject_name') || $subject->isDirty('subject_code')) && !$subject->isDirty('slug')) {
                $subject->slug = Str::slug($subject->subject_name . '-' . $subject->subject_code);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $subject->slug;
                while (static::where('slug', $subject->slug)->where('id', '!=', $subject->id)->exists()) {
                    $subject->slug = $originalSlug . '-' . $count++;
                }
            }
        });
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the faculty that owns the subject.
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the syllabi for the subject.
     */
    public function syllabi()
    {
        return $this->hasMany(Syllabus::class);
    }

    /**
     * Get the question banks for the subject.
     */
    public function questionBanks()
    {
        return $this->hasMany(QuestionBank::class);
    }

    /**
     * Scope a query to only include active subjects.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include subjects from a specific faculty.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $facultyId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByFaculty($query, $facultyId)
    {
        return $query->where('faculty_id', $facultyId);
    }

    /**
     * Scope a query to only include subjects from a specific semester.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $semester
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }
}
