<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasImageUrl
{
    /**
     * URL gambar: gambar bawaan ada di public/images, gambar upload di disk public.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImageUrl($this->image));
    }

    protected function resolveImageUrl(?string $path): ?string
    {
        return match (true) {
            blank($path) => null,
            str_starts_with($path, 'images/') => asset($path),
            default => asset('storage/'.$path),
        };
    }
}
