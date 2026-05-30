<?php

if (!function_exists('getSetting')) {
    function getSetting($key, $default = null)
    {
        static $settings = null;

        if ($settings === null) {
            $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        }

        return $settings[$key] ?? $default;
    }
}