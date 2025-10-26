<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'color_primary',
        'color_secondary',
        'whatsapp',
        'logo',
        'about_profile_image',
        'about_gallery',
        'texts',
        'social_links',
        'email',
        'address',
    ];

    protected $casts = [
        'texts' => 'array',
        'social_links' => 'array',
        'about_gallery' => 'array',
    ];

    public static function get($key, $default = null)
    {
        $setting = self::first();
        
        if (!$setting) {
            return $default;
        }

        return $setting->$key ?? $default;
    }

    public static function getTexts()
    {
        $setting = self::first();
        return $setting ? $setting->texts : [];
    }

    public static function getSocialLinks()
    {
        $setting = self::first();
        return $setting ? $setting->social_links : [];
    }
}

