<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TentangAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/tentang')->assertRedirect('/login');
    }

    public function test_preview_shows_default_content_and_edit_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.tentang.index'))
            ->assertOk()
            ->assertSee('Mitra Tepercaya untuk Beragam Kebutuhan Anda')
            ->assertSee(route('admin.home-sections.edit', 'tentang-mission'), false)
            ->assertSee(route('admin.home-sections.edit', 'tentang-cta'), false);
    }

    public function test_edits_are_shown_on_public_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.home-sections.update', 'tentang-mission'), ['title' => 'Misi Kami', 'description' => "Misi satu\nMisi dua"])
            ->assertRedirect(route('admin.tentang.index'));
        $this->actingAs($user)
            ->put(route('admin.home-sections.update', 'tentang-background'), ['title' => 'Cerita Kami', 'description' => "Paragraf A\n\nParagraf B"])
            ->assertRedirect(route('admin.tentang.index'));

        $this->get(route('tentang'))->assertOk()
            ->assertSee('Misi Kami')->assertSee('Misi dua')
            ->assertSee('Cerita Kami')->assertSee('Paragraf B');
    }

    public function test_contact_is_editable_and_used_on_public_pages_and_mail(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.company-profile.edit'))->assertOk()->assertSee('Alamat');
        $this->actingAs($user)->get(route('admin.tentang.index'))
            ->assertSee(route('admin.company-profile.edit'), false);

        $this->actingAs($user)
            ->put(route('admin.company-profile.update'), [
                'contact_title' => 'Kontak Kami',
                'contact_description' => 'Silakan hubungi.',
                'address' => 'Jl. Baru No. 1',
                'email' => 'baru@contoh.test',
                'phone' => '0812 3456 789',
            ])
            ->assertRedirect(route('admin.tentang.index'));

        $this->get(route('tentang'))->assertSee('Kontak Kami')->assertSee('Jl. Baru No. 1')
            ->assertSee('baru@contoh.test')->assertSee('tel:+62812345', false);
        $this->get('/')->assertSee('baru@contoh.test'); // footer

        $this->post(route('kontak.kirim'), [
            'name' => 'Budi', 'phone' => '0812-3456-7890', 'email' => 'budi@contoh.test', 'subject' => 'Halo', 'message' => 'Pesan uji coba.',
        ]);
        Mail::assertSent(ContactMessage::class, fn ($mail) => $mail->hasTo('baru@contoh.test'));
    }

    public function test_contact_rejects_invalid_input(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.company-profile.update'), ['contact_title' => 'x', 'address' => 'x', 'email' => 'salah', 'phone' => 'abc'])
            ->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_sidebar_highlights_menu_of_the_page_being_edited(): void
    {
        $user = User::factory()->create();
        $activeLabel = '/<a [^>]*aria-current="page"[^>]*>\s*<svg.*?<\/svg>\s*(\w+)/s';

        foreach (['tentang-vision' => 'Tentang', 'layanan-hero' => 'Layanan', 'hero' => 'Home'] as $key => $menu) {
            $html = $this->actingAs($user)->get(route('admin.home-sections.edit', $key))->getContent();
            preg_match($activeLabel, $html, $match);
            $this->assertSame($menu, $match[1], "Menu aktif salah untuk bagian {$key}");
        }

        $html = $this->actingAs($user)->get(route('admin.company-profile.edit'))->getContent();
        preg_match($activeLabel, $html, $match);
        $this->assertSame('Tentang', $match[1]);
    }
}
