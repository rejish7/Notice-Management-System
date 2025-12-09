<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Ad extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Valid positions for ads
     */
    const POSITIONS = [ 'sidebar1','questionbank','syllabus','notes','entrances','sidebar2','sidebar3','notice','results'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'position',
        'image',
        'url',
        'start_date',
        'end_date',
        'is_active',
        'display_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ad) {
            if (empty($ad->slug)) {
                $ad->slug = Str::slug($ad->title);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $ad->slug;
            while (static::where('slug', $ad->slug)->exists()) {
                $ad->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($ad) {
            if ($ad->isDirty('title') && !$ad->isDirty('slug')) {
                $ad->slug = Str::slug($ad->title);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $ad->slug;
                while (static::where('slug', $ad->slug)->where('id', '!=', $ad->id)->exists()) {
                    $ad->slug = $originalSlug . '-' . $count++;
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
     * Get the image URL.
     *
     * @return string|null
     */
     public function getImageUrlAttribute()
     {
         if (!$this->image) {
             return null;
         }
     
         return Storage::url($this->image);
     }
    /**
     * Check if the ad has expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute()
    {
        return $this->end_date ? now()->greaterThan($this->end_date) : false;
    }

    /**
     * Check if the ad is valid (active and not expired).
     *
     * @return bool
     */
    public function getIsValidAttribute()
    {
        return $this->is_active && !$this->is_expired && ($this->start_date ? now()->greaterThanOrEqualTo($this->start_date) : true);
    }

    /**
     * Scope a query to only include active ads.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include ads that are currently valid (active, not expired, and after start date).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeValid($query)
    {
        return $query->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now()->toDateString());
            })
            ->where(function($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', now()->toDateString());
            });
    }

    /**
     * Scope a query to only include ads for a specific position.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $position
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    /**
     * Scope a query to order by display order.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc');
    }
}