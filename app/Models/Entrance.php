<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class Entrance extends Model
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
        'institution',
        'faculty_id',
        'exam_date',
        'application_deadline',
        'exam_fee',
        'website',
        'attachment',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'exam_date' => 'date',
        'application_deadline' => 'date',
        'exam_fee' => 'decimal:5',
        'status' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($entrance) {
            if (empty($entrance->slug)) {
                $entrance->slug = Str::slug($entrance->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $entrance->slug;
            while (static::where('slug', $entrance->slug)->exists()) {
                $entrance->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($entrance) {
            if ($entrance->isDirty('title') && !$entrance->isDirty('slug')) {
                $entrance->slug = Str::slug($entrance->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $entrance->slug;
                while (static::where('slug', $entrance->slug)->where('id', '!=', $entrance->id)->exists()) {
                    $entrance->slug = $originalSlug . '-' . $count++;
                }
            }
        });
    }

    /**
     * Get the faculty that the entrance belongs to.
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
     * Check if the application deadline has passed.
     *
     * @return bool
     */
    public function getIsApplicationClosedAttribute()
    {
        return Carbon::now()->greaterThan($this->application_deadline);
    }

    /**
     * Check if the exam has already happened.
     *
     * @return bool
     */
    public function getIsExamCompletedAttribute()
    {
        return Carbon::now()->greaterThan($this->exam_date);
    }

    /**
     * Format exam fee with currency.
     *
     * @return string
     */
    public function getFormattedExamFeeAttribute()
    {
        return $this->exam_fee ? 'Rs. ' . number_format($this->exam_fee, 2) : 'Free';
    }

    /**
     * Scope a query to only include active entrances.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include upcoming entrances.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query)
    {
        return $query->where('exam_date', '>=', Carbon::now()->format('Y-m-d'));
    }

    /**
     * Scope a query to only include past entrances.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePast($query)
    {
        return $query->where('exam_date', '<', Carbon::now()->format('Y-m-d'));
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
