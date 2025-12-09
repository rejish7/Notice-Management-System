<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Subject;
use App\Models\Faculty;

class QuestionBank extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'university',
        'faculty_id',
        'subject_id',
        'exam_type',
        'exam_year',
        'semester',
        'description',
        'document',
        'status',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($questionBank) {
            if (empty($questionBank->slug)) {
                $questionBank->slug = Str::slug($questionBank->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $questionBank->slug;
            while (static::where('slug', $questionBank->slug)->exists()) {
                $questionBank->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($questionBank) {
            if ($questionBank->isDirty('title') && !$questionBank->isDirty('slug')) {
                $questionBank->slug = Str::slug($questionBank->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $questionBank->slug;
                while (static::where('slug', $questionBank->slug)->where('id', '!=', $questionBank->id)->exists()) {
                    $questionBank->slug = $originalSlug . '-' . $count++;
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the faculty that the question paper belongs to.
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the subject that the question paper belongs to.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the URL for the document.
     *
     * @return string|null
     */
    public function getDocumentUrlAttribute()
    {
        if (!$this->document) {
            return null;
        }
        
        return Storage::url($this->document);
    }

    /**
     * Get the document type based on file extension.
     *
     * @return string|null
     */
    public function getDocumentTypeAttribute()
    {
        if (!$this->document) {
            return null;
        }
        
        $extension = pathinfo($this->document, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif'])) {
            return 'image';
        } elseif (strtolower($extension) === 'pdf') {
            return 'pdf';
        } else {
            return 'document';
        }
    }
}