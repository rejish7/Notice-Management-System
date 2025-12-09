<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'site_name',
        'site_logo',
        'site_description',
        'email',
        'phone',
        'address',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'linkedin_url',
        'meta_keywords',
        'meta_description',
        'maintenance_mode',
        'analytics_code',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'maintenance_mode' => 'boolean',
    ];

    /**
     * Get the site logo URL.
     *
     * @return string|null
     */
    public function getLogoUrlAttribute()
    {
        if (!$this->site_logo) {
            return null;
        }
        
        return Storage::url($this->site_logo);
    }

    /**
     * Get all settings as an associative array.
     *
     * @return array
     */
    public static function getAllSettings()
    {
        return Cache::rememberForever('app_settings', function () {
            $settings = self::first();
            return $settings ? $settings->toArray() : [];
        });
    }

    /**
     * Get a specific setting value.
     *
     * @param string $key
     * @return mixed
     */
    public static function getSetting($key)
    {
        $settings = self::getAllSettings();
        return $settings[$key] ?? null;
    }

    /**
     * Clear the settings cache.
     */
    public static function clearCache()
    {
        Cache::forget('app_settings');
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }
}
