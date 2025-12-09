<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Subject;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Syllabus extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'syllabi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'faculty_id',
        'subject_id',
        'university_name',
        'description',
        'semester',
        'academic_year',
        'document',
        'is_active',
        'slug',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static $rules = [
        'faculty_id' => 'required|exists:faculties,id',
        'subject_id' => 'required|exists:subjects,id',
        'university_name' => 'required|in:TU',
        'description' => 'required',
        'semester' => 'required|in:1,2,3,4,5,6,7,8',
        'academic_year' => 'required',
        'file' => 'nullable|file|mimes:pdf|max:5120'
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($syllabus) {
            if (empty($syllabus->slug)) {
                // Create a meaningful slug using subject, semester and year
                $subject = Subject::find($syllabus->subject_id);
                $title = $subject ? $subject->name . ' ' . $syllabus->semester . ' ' . $syllabus->academic_year : 'syllabus-' . $syllabus->id;
                $syllabus->slug = Str::slug($title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $syllabus->slug;
            while (static::where('slug', $syllabus->slug)->exists()) {
                $syllabus->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($syllabus) {
            // If subject, semester or academic_year changes, update the slug
            if (($syllabus->isDirty('subject_id') || $syllabus->isDirty('semester') || $syllabus->isDirty('academic_year')) 
                && !$syllabus->isDirty('slug')) {
                $subject = Subject::find($syllabus->subject_id);
                $title = $subject ? $subject->name . ' ' . $syllabus->semester . ' ' . $syllabus->academic_year : 'syllabus-' . $syllabus->id;
                $syllabus->slug = Str::slug($title);
                
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $syllabus->slug;
                while (static::where('slug', $syllabus->slug)->where('id', '!=', $syllabus->id)->exists()) {
                    $syllabus->slug = $originalSlug . '-' . $count++;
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
     * Get the faculty that owns the syllabus.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the subject that owns the syllabus.
     */
    public function subject()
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
     * Scope a query to only include active syllabi.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}