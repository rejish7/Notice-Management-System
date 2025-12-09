<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Notice extends Model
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
        'content',
        'type',
        'faculty_id',
        'notice_date',
        'expiry_date',
        'attachment',
        'status',
        'views',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'notice_date' => 'date',
        'expiry_date' => 'date',
        'status' => 'boolean',
        'views' => 'integer',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($notice) {
            if (empty($notice->slug)) {
                $notice->slug = Str::slug($notice->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $notice->slug;
            while (static::where('slug', $notice->slug)->exists()) {
                $notice->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($notice) {
            if ($notice->isDirty('title') && !$notice->isDirty('slug')) {
                $notice->slug = Str::slug($notice->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $notice->slug;
                while (static::where('slug', $notice->slug)->where('id', '!=', $notice->id)->exists()) {
                    $notice->slug = $originalSlug . '-' . $count++;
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
     * Get the faculty that owns the notice.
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
     * Check if the notice has expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute()
    {
        return $this->expiry_date ? now()->greaterThan($this->expiry_date) : false;
    }

    /**
     * Scope a query to only include active notices.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include notices that have not expired.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function($query) {
            $query->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>=', now()->toDateString());
        });
    }

    /**
     * Scope a query to only include notices of a specific type.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Increment the view count of the notice.
     *
     * @return void
     */
    public function incrementViews()
    {
        $this->increment('views');
    }
}
