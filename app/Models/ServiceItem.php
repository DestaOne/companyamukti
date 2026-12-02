<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ServiceItem extends Model
{
    use HasImageUrl, LogsActivity;

    protected $fillable = ['service_category_id', 'slug', 'title', 'description', 'products', 'image'];

    protected function casts(): array
    {
        return ['products' => 'array'];
    }

    // Judul ringkas untuk daftar sempit (footer): awalan "Perdagangan Eceran" sama di hampir semua layanan
    protected function shortTitle(): Attribute
    {
        return Attribute::get(fn () => Str::of($this->title)->after('Perdagangan Eceran ')->ucfirst()->toString());
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }
}
