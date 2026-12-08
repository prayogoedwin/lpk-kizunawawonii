<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Page extends Model
{
    public const TYPE_CUSTOM = 'custom';

    /**
     * @var array<string, string>
     */
    public const FIXED_TYPES = [
        'beranda' => 'Beranda',
        'program' => 'Program',
        'alur' => 'Alur',
        'persyaratan' => 'Persyaratan',
        'profil' => 'Profil',
        'galeri' => 'Galeri',
        'blog' => 'Blog',
        'kontak' => 'Kontak',
    ];

    /**
     * @var list<string>
     */
    public const RESERVED_SLUGS = [
        'login',
        'register',
        'logout',
        'dashboard',
        'maintenance',
        'coming-soon',
        'up',
        'users',
        'roles',
        'permissions',
        'settings',
        'admin',
        'api',
    ];

    protected $fillable = [
        'type',
        'slug',
        'title_id',
        'title_ja',
        'is_locked',
        'is_published',
        'sort',
    ];

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort')->orderBy('id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function typeLabel(): string
    {
        return self::FIXED_TYPES[$this->type] ?? 'Dinamis';
    }

    public function publicUrl(): string
    {
        if ($this->slug === 'beranda') {
            return route('home');
        }

        return route('site.page', $this);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'halaman';
        $slug = $base;
        $i = 2;

        while (
            in_array($slug, self::RESERVED_SLUGS, true)
            || static::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
