<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private array $data = [
        'name' => 'Budi',
        'phone' => '0812-3456-7890',
        'email' => 'budi@example.com',
        'subject' => 'Tanya produk',
        'message' => 'Halo, saya ingin bertanya tentang produk.',
    ];

    public function test_message_is_saved_and_mail_links_are_prefilled(): void
    {
        $this->post(route('kontak.kirim'), $this->data)
            ->assertRedirect(route('tentang').'#kontak')
            ->assertSessionHas('contact_sent');

        $this->assertDatabaseHas('messages', ['name' => 'Budi', 'subject' => 'Tanya produk', 'read_at' => null]);

        $links = session('mail_links');
        $this->assertStringStartsWith('https://mail.google.com/mail/?view=cm', $links['gmail']);
        $this->assertStringStartsWith('mailto:'.config('company.email'), $links['mailto']);
        $this->assertStringContainsString(rawurlencode('Tanya produk'), $links['mailto']);
        $this->assertStringContainsString(rawurlencode($this->data['message']), $links['gmail']);
    }

    public function test_notice_with_manual_link_is_shown_above_form(): void
    {
        $this->followingRedirects()->post(route('kontak.kirim'), $this->data)
            ->assertSee('pindah ke email secara manual')
            ->assertSee('mail.google.com', false);
    }

    public function test_invalid_message_is_rejected(): void
    {
        $this->post(route('kontak.kirim'), ['name' => '', 'phone' => 'abc', 'email' => 'bukan-email', 'subject' => '', 'message' => 'pendek'])
            ->assertSessionHasErrors(['name', 'phone', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_admin_sees_message_in_menu_bell_and_can_read_and_reply(): void
    {
        $this->post(route('kontak.kirim'), $this->data);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.messages.index'))
            ->assertOk()->assertSee('Tanya produk')->assertSee('Baru')
            ->assertSee('data-notif-dot', false)
            ->assertSee('1 belum dibaca')
            ->assertSee('Pesan baru dari Budi: Tanya produk');

        $message = Message::first();
        $this->get(route('admin.messages.show', $message))->assertOk()
            ->assertSee('budi@example.com')
            ->assertSee('Halo, saya ingin bertanya')
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('mailto:budi@example.com', false);

        $this->get(route('admin.messages.index'))
            ->assertDontSee('data-notif-count', false)
            ->assertDontSee('Pesan baru dari Budi');
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_admin_can_delete_message_and_guest_cannot_view(): void
    {
        $this->post(route('kontak.kirim'), $this->data);
        $message = Message::first();

        $this->get(route('admin.messages.show', $message))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_dashboard_lists_real_messages(): void
    {
        $this->post(route('kontak.kirim'), $this->data);

        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))
            ->assertSee('Budi')->assertSee('1 belum dibaca');
    }

    public function test_messages_are_limited_per_ip(): void
    {
        config(['contact.max_messages' => 2]);

        $this->post(route('kontak.kirim'), $this->data)->assertSessionHas('contact_sent');
        $this->post(route('kontak.kirim'), $this->data)->assertSessionHas('contact_sent');

        $this->post(route('kontak.kirim'), $this->data)
            ->assertRedirect(route('tentang').'#kontak')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('messages', 2);
    }
}
