<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    use LogsActivity;

    protected $fillable = ['slug', 'title', 'tab', 'icon'];

    public function items(): HasMany
    {
        return $this->hasMany(ServiceItem::class)->orderBy('id');
    }
}
