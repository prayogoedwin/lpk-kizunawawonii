<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PageSection extends Model
{
    protected $fillable = [
        'page_id',
        'key',
        'sort',
        'is_locked',
        'heading_id',
        'heading_ja',
        'note_id',
        'note_ja',
        'body_id',
        'body_ja',
        'image_url',
        'file_path',
    ];

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function fileUrl(): ?string
    {
        if (blank($this->file_path)) {
            return null;
        }

        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return $this->file_path;
        }

        return '/storage/'.ltrim($this->file_path, '/');
    }

    public function isPdf(): bool
    {
        return str_ends_with(strtolower((string) $this->file_path), '.pdf');
    }

    public function isImage(): bool
    {
        return (bool) preg_match('/\.(jpe?g|png|webp|gif)$/i', (string) $this->file_path);
    }

    public function deleteStoredFile(): void
    {
        if (blank($this->file_path) || str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($this->file_path);
    }
}
