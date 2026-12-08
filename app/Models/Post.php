<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Post extends Model
{
    /**
     * @var list<string>
     */
    private const MONTHS_ID = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    protected $fillable = [
        'slug',
        'title_id',
        'title_ja',
        'excerpt_id',
        'excerpt_ja',
        'body_id',
        'body_ja',
        'image_url',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function dialogId(): string
    {
        return 'blog-'.$this->slug;
    }

    public function dateLabelId(): string
    {
        $date = $this->published_at ?? Carbon::today();

        return $date->day.' '.self::MONTHS_ID[$date->month].' '.$date->year;
    }

    public function dateLabelJa(): string
    {
        $date = $this->published_at ?? Carbon::today();

        return $date->year.'年'.$date->month.'月'.$date->day.'日';
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 2;

        while (
            static::query()
                ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
