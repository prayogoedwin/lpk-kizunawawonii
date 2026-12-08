<?php

namespace App\Models;

use App\Models\Concerns\OrdersBySort;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PartnerCampus extends Model
{
    use OrdersBySort;

    protected $fillable = [
        'name_id',
        'name_ja',
        'city_id',
        'city_ja',
        'sort',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
