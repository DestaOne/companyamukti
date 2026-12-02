<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Services\MessageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class MessageController extends Controller
{
    public function __construct(private MessageService $messageService) {}

    public function index(): View
    {
        return view('admin.messages.index', ['messages' => $this->messageService->paginate()]);
    }

    public function show(Message $message): View
    {
        // Membuka pesan menandainya sudah dibaca (hilang dari lonceng)
        $this->messageService->markAsRead($message);

        return view('admin.messages.show', ['message' => $message]);
    }

    public function destroy(Message $message): RedirectResponse
    {
        try {
            $this->messageService->delete($message);
        } catch (Throwable $e) {
            report($e);

            return back()->with(FlashHelper::error('Gagal menghapus pesan.'));
        }

        return redirect()->route('admin.messages.index')
            ->with(FlashHelper::success('Pesan berhasil dihapus.'));
    }
}
