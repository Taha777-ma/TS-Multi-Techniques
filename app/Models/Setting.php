<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
    }

    public static function allCached(): \Illuminate\Support\Collection
    {
        return Cache::remember('settings.all', 3600, function () {
            return static::query()->pluck('value', 'key');
        });
    }

    public static function get(string $key, $default = null)
    {
        return static::allCached()->get($key, $default);
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}