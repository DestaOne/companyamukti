<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreContactRequest;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class ContactController extends Controller
{
    public function __construct(private ContactService $contactService) {}

    public function store(StoreContactRequest $request): RedirectResponse
    {
        try {
            $mailLinks = $this->contactService->send($request->validated());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Pesan gagal dikirim. Silakan coba lagi.');
        }

        return redirect()->to(route('tentang').'#kontak')
            ->with('contact_sent', 'Terima kasih, pesan Anda sudah kami terima. Kami akan segera menghubungi Anda.')
            ->with('mail_links', $mailLinks);
    }
}
