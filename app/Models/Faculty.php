<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Faculty extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'syllabus',
        'logo',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($faculty) {
            if (empty($faculty->slug)) {
                $faculty->slug = Str::slug($faculty->name);
            }
            // Ensure slug uniqueness
            $count = 1;
            $originalSlug = $faculty->slug;
            while (static::where('slug', $faculty->slug)->exists()) {
                $faculty->slug = $originalSlug . '-' . $count++;
            }
        });

        static::updating(function ($faculty) {
            if ($faculty->isDirty('name') && !$faculty->isDirty('slug')) {
                $faculty->slug = Str::slug($faculty->name);
                // Ensure slug uniqueness
                $count = 1;
                $originalSlug = $faculty->slug;
                while (static::where('slug', $faculty->slug)->where('id', '!=', $faculty->id)->exists()) {
                    $faculty->slug = $originalSlug . '-' . $count++;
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
     * Get the subjects for the faculty.
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Get the syllabi for the faculty.
     */
    public function syllabi()
    {
        return $this->hasMany(Syllabus::class);
    }

    /**
     * Get the entrances for the faculty.
     */
    public function entrances()
    {
        return $this->hasMany(Entrance::class);
    }

    /**
     * Get the question banks for the faculty.
     */
    public function questionBanks()
    {
        return $this->hasMany(QuestionBank::class);
    }

    /**
     * Get the logo URL.
     *
     * @return string|null
     */
    public function getLogoUrlAttribute()
    {
        if (!$this->logo) {
            return null;
        }
        
        return Storage::url($this->logo);
    }

    /**
     * Scope a query to only include active faculties.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
