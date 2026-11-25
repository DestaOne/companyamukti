<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceItem extends Model
{
    use HasImageUrl, LogsActivity;

    protected $fillable = ['service_category_id', 'slug', 'title', 'description', 'products', 'image'];

    protected function casts(): array
    {
        return ['products' => 'array'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }
}
