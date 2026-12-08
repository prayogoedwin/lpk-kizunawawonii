<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'parent_id',
        'page_id',
        'url',
        'label_id',
        'label_ja',
        'sort',
        'is_locked',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort')->orderBy('id');
    }

    public function href(): string
    {
        if ($this->page) {
            return $this->page->publicUrl();
        }

        return $this->url ?: '#';
    }

    public function opensInNewTab(): bool
    {
        return $this->page_id === null
            && is_string($this->url)
            && (str_starts_with($this->url, 'http://') || str_starts_with($this->url, 'https://'));
    }

    /**
     * @return list<int>
     */
    public function subtreeIds(): array
    {
        $ids = [$this->id];
        $pending = [$this->id];

        while ($pending !== []) {
            $children = self::query()->whereIn('parent_id', $pending)->pluck('id')->all();
            $ids = array_merge($ids, $children);
            $pending = $children;
        }

        return $ids;
    }

    public function contains(self $menu): bool
    {
        if ($this->id === $menu->id) {
            return true;
        }

        foreach ($this->children as $child) {
            if ($child->contains($menu)) {
                return true;
            }
        }

        return false;
    }
}
