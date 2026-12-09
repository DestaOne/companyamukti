<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityLogService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return ActivityLog::latest()->latest('id')->paginate($perPage);
    }

    /**
     * Jumlah kegiatan baru sejak admin terakhir membuka menu Aktivitas.
     */
    public function unreadCount(User $user): int
    {
        return $this->unreadQuery($user)->count();
    }

    private function unreadQuery(User $user): Builder
    {
        return ActivityLog::when($user->activity_seen_at, fn ($query, $seenAt) => $query->where('created_at', '>', $seenAt));
    }

    /**
     * Kegiatan yang belum dilihat (terbaru dulu), untuk daftar di lonceng. Dibatasi agar halaman tetap ringan.
     *
     * @return Collection<int, ActivityLog>
     */
    public function unread(User $user, int $limit = 20): Collection
    {
        return $this->unreadQuery($user)->latest()->latest('id')->limit($limit)->get();
    }

    public function markAsRead(User $user): void
    {
        $user->forceFill(['activity_seen_at' => now()])->save();
    }

    /**
     * Catat kegiatan autentikasi (login, logout, gagal login). Kegiatan data dicatat trait LogsActivity.
     */
    public function recordAuth(string $action, ?int $userId, ?string $email = null, ?string $ipAddress = null): void
    {
        ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'description' => config("activity.auth.{$action}").($action === 'failed' && $email ? " ({$email})" : ''),
            'location' => config('activity.auth_location'),
            'ip_address' => $ipAddress,
        ]);
    }
}
