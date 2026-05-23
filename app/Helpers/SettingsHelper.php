<?php

if (!function_exists('setting')) {
    /**
     * Get a setting from the database or return a default value.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key, $default = null)
    {
        // For performance, you'd typically cache this.
        // Cache::rememberForever('settings', function () { return App\Models\Setting::pluck('value', 'key'); });
        
        $setting = \App\Models\Setting::where('key', $key)->first();
        
        return $setting ? $setting->value : $default;
    }
}
