<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

// Tidak boleh memakai trait LogsActivity (menghindari rekursi)
class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'description', 'location', 'ip_address', 'subject_type', 'subject_id', 'changes'];

    protected function casts(): array
    {
        return ['changes' => 'array'];
    }

    /**
     * Waktu kegiatan dalam zona waktu admin (config admin.timezone), bukan zona waktu penyimpanan.
     */
    protected function occurredAt(): Attribute
    {
        return Attribute::get(fn () => $this->created_at->copy()->timezone(config('admin.timezone'))->translatedFormat('d M Y, H:i:s'));
    }
}
