<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    use HasImageUrl, LogsActivity;

    protected $fillable = ['key', 'title', 'description', 'button_text', 'secondary_button_text', 'image'];

    /**
     * Menu admin tempat bagian ini diedit (dipakai log aktivitas), dari awalan key.
     */
    public function activityLocation(): string
    {
        return match (true) {
            str_starts_with($this->key, 'tentang-') => 'Tentang',
            str_starts_with($this->key, 'layanan-') => 'Layanan',
            default => 'Home',
        };
    }
}
