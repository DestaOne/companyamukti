<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugHelper
{
    /**
     * Slug dari judul yang dijamin belum dipakai di tabel model tersebut.
     *
     * @param  class-string<Model>  $model
     */
    public static function unique(string $title, string $model): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;

        for ($i = 2; $model::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
