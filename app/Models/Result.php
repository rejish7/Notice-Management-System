<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Result extends Model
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
        'description',
        'faculty_id',
        'exam_type',
        'year',
        'semester',
        'result_date',
        'document',
        'external_url',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'result_date' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Get the faculty that owns the result.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the document URL.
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
     * @return string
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

    /**
     * Check if the result has an external URL.
     *
     * @return bool
     */
    public function getHasExternalUrlAttribute()
    {
        return !empty($this->external_url);
    }

    /**
     * Scope a query to only include active results.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include results of a specific exam type.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfExamType($query, $type)
    {
        return $query->where('exam_type', $type);
    }

    /**
     * Scope a query to only include results from a specific year.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $year
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * Scope a query to only include results from a specific semester.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $semester
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($result) {
            if (empty($result->slug)) {
                $result->slug = Str::slug($result->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $result->slug;
            while (static::where('slug', $result->slug)->exists()) {
                $result->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($result) {
            if ($result->isDirty('title') && !$result->isDirty('slug')) {
                $result->slug = Str::slug($result->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $result->slug;
                while (static::where('slug', $result->slug)->where('id', '!=', $result->id)->exists()) {
                    $result->slug = $originalSlug . '-' . $count++;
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
}
