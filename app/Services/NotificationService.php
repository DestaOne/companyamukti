<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Notifikasi lonceng admin: gabungan kegiatan baru dan pesan baru.
 */
class NotificationService
{
    public function __construct(
        private ActivityLogService $activityLogService,
        private MessageService $messageService,
    ) {}

    public function count(User $user): int
    {
        return $this->activityLogService->unreadCount($user) + $this->messageService->unreadCount();
    }

    /**
     * Terbaru dulu. Tiap item: title, meta, url, at.
     *
     * @return Collection<int, array{title: string, meta: string, url: string, at: Carbon}>
     */
    public function latest(User $user, int $limit = 20): Collection
    {
        $activities = $this->activityLogService->unread($user, $limit)->map(fn ($activity) => [
            'title' => $activity->description ?? $activity->action,
            'meta' => ($activity->location ?? '-').' · '.$activity->occurred_at,
            'url' => route('admin.activities.index'),
            'at' => $activity->created_at,
        ]);

        $messages = $this->messageService->unread($limit)->map(fn ($message) => [
            'title' => "Pesan baru dari {$message->name}: {$message->subject}",
            'meta' => 'Pesan · '.$message->received_at,
            'url' => route('admin.messages.show', $message),
            'at' => $message->created_at,
        ]);

        return $activities->concat($messages)->sortByDesc('at')->take($limit)->values();
    }
}
