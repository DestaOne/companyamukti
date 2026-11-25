<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_is_sent_to_company_email(): void
    {
        Mail::fake();

        $this->post(route('kontak.kirim'), [
            'name' => 'Budi',
            'phone' => '0812-3456-7890',
            'email' => 'budi@example.com',
            'subject' => 'Tanya produk',
            'message' => 'Halo, saya ingin bertanya tentang produk.',
        ])->assertRedirect(route('tentang').'#kontak')
            ->assertSessionHas('contact_sent');

        Mail::assertSent(ContactMessage::class, fn ($mail) => $mail->hasTo(config('company.email')));
    }

    public function test_invalid_message_is_rejected(): void
    {
        Mail::fake();

        $this->post(route('kontak.kirim'), ['name' => '', 'phone' => 'abc', 'email' => 'bukan-email', 'subject' => '', 'message' => 'pendek'])
            ->assertSessionHasErrors(['name', 'phone', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }
}
