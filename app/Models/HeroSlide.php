<?php

namespace App\Models;

use App\Models\Concerns\OrdersBySort;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    use OrdersBySort;

    protected $fillable = [
        'image_path',
        'focus_x',
        'focus_y',
        'title_id',
        'title_ja',
        'description_id',
        'description_ja',
        'button_label_id',
        'button_label_ja',
        'button_url',
        'sort',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'focus_x' => 'float',
            'focus_y' => 'float',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function hasButton(): bool
    {
        return filled($this->button_label_id) && filled($this->button_url);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }

            return Storage::disk('public')->url($this->image_path);
        });
    }

    public function deleteStoredFile(): void
    {
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($this->image_path);
    }
}
