<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    use HasImageUrl, LogsActivity;

    protected $fillable = ['title', 'image', 'full_image', 'position'];

    /**
     * URL versi besar untuk pratinjau (jatuh ke gambar utama bila tidak ada versi besar).
     */
    protected function fullUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImageUrl($this->full_image ?: $this->image));
    }
}
