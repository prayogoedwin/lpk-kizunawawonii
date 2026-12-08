<?php

namespace App\Models\Concerns;

trait OrdersBySort
{
    public function moveSort(string $direction): void
    {
        $sibling = static::query()
            ->where('sort', $direction === 'up' ? '<' : '>', $this->sort)
            ->orderBy('sort', $direction === 'up' ? 'desc' : 'asc')
            ->orderBy('id', $direction === 'up' ? 'desc' : 'asc')
            ->first();

        if (! $sibling) {
            return;
        }

        $current = $this->sort;
        $this->update(['sort' => $sibling->sort]);
        $sibling->update(['sort' => $current]);
    }
}
