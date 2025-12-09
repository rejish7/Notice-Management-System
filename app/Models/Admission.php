<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Admission extends Model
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
        'start_date',
        'end_date',
        'application_fee',
        'website',
        'contact_email',
        'contact_phone',
        'attachment',
        'status',
        'views',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($admission) {
            if (empty($admission->slug)) {
                $admission->slug = Str::slug($admission->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $admission->slug;
            while (static::where('slug', $admission->slug)->exists()) {
                $admission->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($admission) {
            if ($admission->isDirty('title') && !$admission->isDirty('slug')) {
                $admission->slug = Str::slug($admission->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $admission->slug;
                while (static::where('slug', $admission->slug)->where('id', '!=', $admission->id)->exists()) {
                    $admission->slug = $originalSlug . '-' . $count++;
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
        'start_date' => 'date',
        'end_date' => 'date',
        'application_fee' => 'decimal:5',
        'status' => 'boolean',
        'views' => 'integer',
    ];

    public static $rules = [
        'admissionform_date' => 'required|date',
        'status' => 'required|boolean',
        'application_urls' => 'required|array',
        'application_urls.*' => 'required|url',
        'academic_year' => 'required|string|regex:/^\d{4}-\d{4}$/',
        'semester' => 'required|integer|min:1|max:8',
        'remarks' => 'nullable|string',
        'faculty_id' => 'required|exists:faculties,id'
    ];

    /**
     * Get the faculty that owns the admission.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the attachment URL.
     *
     * @return string|null
     */
    public function getAttachmentUrlAttribute()
    {
        if (!$this->attachment) {
            return null;
        }
        
        return Storage::url($this->attachment);
    }

    /**
     * Check if the admission has expired (past end date).
     *
     * @return bool
     */
    public function getIsExpiredAttribute()
    {
        return $this->end_date ? now()->greaterThan($this->end_date) : false;
    }

    /**
     * Format application fee with currency.
     *
     * @return string
     */
    public function getFormattedApplicationFeeAttribute()
    {
        return $this->application_fee ? 'Rs. ' . number_format($this->application_fee, 2) : 'Free';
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
     * Scope a query to only include active admissions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include ongoing admissions (not expired).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOngoing($query)
    {
        return $query->where(function($query) {
            $query->whereNull('end_date')
                  ->orWhere('end_date', '>=', now()->toDateString());
        })->where('start_date', '<=', now()->toDateString());
    }

    /**
     * Scope a query to only include upcoming admissions (not started yet).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now()->toDateString());
    }

    /**
     * Scope a query to only include past admissions (expired).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePast($query)
    {
        return $query->whereNotNull('end_date')
                     ->where('end_date', '<', now()->toDateString());
    }
}
