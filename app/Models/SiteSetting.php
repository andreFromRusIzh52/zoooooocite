<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get($key, $default = null)
    {
        Cache::forget('site_settings');
        $settings = Cache::remember('site_settings', 3600, function () {
            return SiteSetting::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }

    public static function set($key, $value)
    {
        Cache::forget('site_settings');
        return SiteSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}