<?php

namespace App\Services;

use App\Models\SiteSetting;

class SettingsService
{
    public function get($key, $default = null)
    {
        return SiteSetting::where('key', $key)->value('value') ?? $default;
    }

    public function set($key, $value)
    {
        return SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
