<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'app_settings_all';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Ambil seluruh pengaturan dari cache (keyed by key).
     */
    public static function allCached()
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::all()->keyBy('key');
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::allCached()->get($key)?->value ?? $default;
    }
}