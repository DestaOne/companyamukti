<?php

namespace App\Services;

use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MessageService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Message::latest()->latest('id')->paginate($perPage);
    }

    /**
     * Pesan terbaru untuk ringkasan di dashboard.
     *
     * @return Collection<int, Message>
     */
    public function recent(int $limit): Collection
    {
        return Message::latest()->latest('id')->limit($limit)->get();
    }

    public function store(array $data): Message
    {
        return Message::create($data);
    }

    public function unreadCount(): int
    {
        return Message::unread()->count();
    }

    /**
     * Pesan yang belum dibuka (terbaru dulu), untuk daftar di lonceng. Dibatasi agar halaman tetap ringan.
     *
     * @return Collection<int, Message>
     */
    public function unread(int $limit = 20): Collection
    {
        return Message::unread()->latest()->latest('id')->limit($limit)->get();
    }

    public function markAsRead(Message $message): void
    {
        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }
    }

    public function delete(Message $message): void
    {
        $message->delete();
    }
}
