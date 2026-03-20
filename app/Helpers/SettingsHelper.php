<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Get a setting value with optional default.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('settings_group')) {
    /**
     * Get all settings for a specific group.
     *
     * @param string $group
     * @return \Illuminate\Support\Collection
     */
    function settings_group(string $group)
    {
        return Setting::inGroup($group)->get()->map(function ($setting) {
            return [
                'key' => $setting->key,
                'value' => $setting->getTypedValue(),
                'label' => $setting->label,
                'description' => $setting->description,
            ];
        });
    }
}

if (!function_exists('public_settings')) {
    /**
     * Get all public settings grouped by category (for frontend use).
     *
     * @return array
     */
    function public_settings()
    {
        return cache()->remember('public_settings', 3600, function () {
            return Setting::public()
                ->get()
                ->groupBy('group')
                ->map(function ($settings) {
                    return $settings->mapWithKeys(function ($setting) {
                        return [$setting->key => $setting->getTypedValue()];
                    });
                })
                ->toArray();
        });
    }
}
