<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoSetting extends Model
{
    public const CACHE_KEY = 'seo.settings';

    protected $fillable = [
        'site_name',
        'title',
        'description',
        'keywords',
    ];

    /**
     * @return array{site_name: string, title: string, description: string, keywords: string}
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'LPK Kizuna Wawonii Indonesia',
            'title' => 'LPK Kizuna Wawonii Indonesia | Pelatihan bahasa dan magang ke Jepang',
            'description' => 'LPK di Kendari, Sulawesi Tenggara: pelatihan bahasa Jepang, magang, internship kampus, dan Tokutei Ginou.',
            'keywords' => 'LPK, Kizuna Wawonii, magang Jepang, pelatihan bahasa Jepang, Kendari',
        ];
    }

    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting) {
            return $setting;
        }

        return static::query()->create(static::defaults());
    }

    public static function cached(): self
    {
        /** @var array{site_name: string, title: string, description: string, keywords: string|null} $attributes */
        $attributes = Cache::rememberForever(self::CACHE_KEY, function (): array {
            return static::current()->only(['site_name', 'title', 'description', 'keywords']);
        });

        $setting = new static;
        $setting->forceFill($attributes);
        $setting->exists = true;

        return $setting;
    }

    public static function refreshCache(): self
    {
        Cache::forget(self::CACHE_KEY);

        return static::cached();
    }
}
