<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Note extends Model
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
        'subject_id',
        'author',
        'semester',
        'year',
        'document',
        'content',
        'status',
        'downloads',
        'views',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($note) {
            if (empty($note->slug)) {
                $note->slug = Str::slug($note->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $note->slug;
            while (static::where('slug', $note->slug)->exists()) {
                $note->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($note) {
            if ($note->isDirty('title') && !$note->isDirty('slug')) {
                $note->slug = Str::slug($note->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $note->slug;
                while (static::where('slug', $note->slug)->where('id', '!=', $note->id)->exists()) {
                    $note->slug = $originalSlug . '-' . $count++;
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
        'downloads' => 'integer',
        'views' => 'integer',
    ];

    /**
     * Get the faculty that owns the note.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the subject that owns the note.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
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
     * Increment the download count.
     *
     * @return void
     */
    public function incrementDownloads()
    {
        $this->increment('downloads');
    }

    /**
     * Increment the view count.
     *
     * @return void
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Scope a query to only include active notes.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include notes from a specific faculty.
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
     * Scope a query to only include notes for a specific subject.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $subjectId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    /**
     * Scope a query to only include notes for a specific semester.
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
