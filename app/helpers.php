<?php

if (!function_exists('setting')) {
    /**
     * Get a site setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key, $default = null)
    {
        $settings = cache()->remember('site_settings', 3600, function () {
            return \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }
}

if (!function_exists('asset_setting')) {
    /**
     * Get a site setting that is a file/image path
     *
     * @param string $key
     * @param mixed $default
     * @return string
     */
    function asset_setting($key, $default = null)
    {
        $value = setting($key, $default);
        
        if ($value && !str_starts_with($value, 'http')) {
            return asset('storage/' . $value);
        }
        
        return $value ?? $default;
    }
}
