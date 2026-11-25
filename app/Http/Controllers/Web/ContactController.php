<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Mail::to(config('company.email'))->send(
            new ContactMessage($data['name'], $data['phone'], $data['email'], $data['subject'], $data['message'])
        );

        return redirect()->to(route('tentang').'#kontak')
            ->with('contact_sent', 'Terima kasih, pesan Anda sudah terkirim. Kami akan segera menghubungi Anda.');
    }
}
