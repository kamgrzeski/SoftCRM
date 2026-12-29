<?php

namespace App\Queries;

use App\Models\Setting;

/**
 * Class SettingsQueries
 *
 * Query class for handling operations related to the SettingsModel.
 */
class SettingQueries
{
    /**
     * Get all settings.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Setting::all();
    }

    public static function getSettingValue(string $key)
    {
        return Setting::where('key', $key)->latest('id')->value('value');
    }

    /**
     * Get the number of rows per page for paginated lists.
     * Falls back to 10 when the setting is missing or not a positive number.
     */
    public static function getPaginationSize(): int
    {
        $size = (int) Setting::where('key', 'pagination_size')->value('value');

        return $size > 0 ? $size : 10;
    }
}
