<?php

namespace Tests\Feature;

use App\Helpers\FlashHelper;
use App\Models\HomeSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/home-sections')->assertRedirect('/login');
        $this->put('/admin/home-sections/hero', ['title' => 'x'])->assertRedirect('/login');
    }

    public function test_preview_shows_default_content_and_edit_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.home-sections.index'))
            ->assertOk()
            ->assertSee(config('home.sections.hero.title'))
            ->assertSee(route('admin.home-sections.edit', 'advantage-2'), false);
    }

    public function test_edit_form_renders_and_unknown_key_is_404(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.home-sections.edit', 'hero'))->assertOk()->assertSee('Judul');
        $this->actingAs($user)->get('/admin/home-sections/lain/edit')->assertNotFound();
    }

    public function test_update_is_saved_and_shown_on_public_home(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.home-sections.update', 'hero'), ['title' => 'Judul Baru Hero', 'description' => 'Deskripsi baru'])
            ->assertRedirect(route('admin.home-sections.index'));

        $this->assertDatabaseHas('home_sections', ['key' => 'hero', 'title' => 'Judul Baru Hero']);
        $this->get('/')->assertOk()->assertSee('Judul Baru Hero');
    }

    public function test_button_texts_are_editable_and_fall_back_to_default_when_empty(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.home-sections.update', 'hero'), ['title' => 'Hero', 'button_text' => 'Pesan Sekarang', 'secondary_button_text' => 'Lihat Katalog'])
            ->assertRedirect();
        $this->actingAs($user)
            ->put(route('admin.home-sections.update', 'cta'), ['title' => 'CTA', 'button_text' => 'Kontak Kami'])
            ->assertRedirect();

        $this->get('/')->assertSee('Pesan Sekarang')->assertSee('Lihat Katalog')->assertSee('Kontak Kami');

        $this->actingAs($user)->put(route('admin.home-sections.update', 'cta'), ['title' => 'CTA', 'button_text' => '']);
        $this->get('/')->assertSee('Hubungi Kami');
    }

    public function test_success_popup_is_shown_after_update(): void
    {
        $this->actingAs(User::factory()->create())
            ->followingRedirects()
            ->put(route('admin.home-sections.update', 'hero'), ['title' => 'Baru'])
            ->assertSee('Bagian berhasil diperbarui.')
            ->assertSee('Berhasil');
    }

    public function test_error_popup_is_shown_on_failure(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(FlashHelper::error('Gagal memperbarui bagian.', 'Oops'))
            ->get(route('admin.home-sections.index'))
            ->assertSee('Gagal memperbarui bagian.')
            ->assertSee('Oops');
    }

    public function test_image_upload_replaces_old_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('admin.home-sections.update', 'cta'), [
            'title' => 'CTA', 'image' => UploadedFile::fake()->image('a.jpg'),
        ]);
        $first = HomeSection::firstWhere('key', 'cta')->image;
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->put(route('admin.home-sections.update', 'cta'), [
            'title' => 'CTA', 'image' => UploadedFile::fake()->image('b.jpg'),
        ]);
        Storage::disk('public')->assertMissing($first);
    }

    public function test_title_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.home-sections.update', 'hero'), ['title' => ''])
            ->assertSessionHasErrors('title');
    }
}
