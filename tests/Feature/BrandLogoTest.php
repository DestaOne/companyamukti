<?php

namespace Tests\Feature;

use App\Models\BrandSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_logos_are_used_until_changed(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('images/logo.png')
            ->assertSee('images/favicon.jpg');
    }

    public function test_admin_can_replace_logo_and_it_shows_on_public_site(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('admin.brand.update', 'navbar_logo'), [
            'navbar_logo' => UploadedFile::fake()->image('baru.png', 200, 80),
        ])->assertSessionHasNoErrors();

        $path = BrandSetting::first()->navbar_logo;
        Storage::disk('public')->assertExists($path);
        $this->get('/')->assertSee('storage/'.$path);
        $this->assertDatabaseHas('activity_logs', ['location' => 'Logo']);
    }

    public function test_favicon_accepts_ico_but_logo_does_not(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $ico = fn () => UploadedFile::fake()->create('i.ico', 4, 'image/x-icon');

        $this->actingAs($user)->put(route('admin.brand.update', 'favicon'), ['favicon' => $ico()])
            ->assertSessionHasNoErrors();
        $this->actingAs($user)->put(route('admin.brand.update', 'navbar_logo'), ['navbar_logo' => $ico()])
            ->assertSessionHasErrors('navbar_logo');
    }

    public function test_admin_can_reset_logo_to_default(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('admin.brand.update', 'footer_logo'), [
            'footer_logo' => UploadedFile::fake()->image('f.png'),
        ]);
        $path = BrandSetting::first()->footer_logo;

        $this->actingAs($user)->get(route('admin.brand.index'))->assertSee('Kembalikan ke semula');
        $this->actingAs($user)->delete(route('admin.brand.destroy', 'footer_logo'))->assertSessionHas('flash');

        $this->assertNull(BrandSetting::first()->footer_logo);
        Storage::disk('public')->assertMissing($path);
        $this->get('/')->assertSee('images/logo.png');
    }

    public function test_unknown_slot_is_not_found_and_guest_is_redirected(): void
    {
        $this->actingAs(User::factory()->create())->delete('/admin/logo/lainnya')->assertNotFound();
        auth()->logout();
        $this->get(route('admin.brand.index'))->assertRedirect(route('login'));
    }

    public function test_oversized_logo_shows_too_large_popup(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.brand.update', 'navbar_logo'), [
                'navbar_logo' => UploadedFile::fake()->create('besar.png', 3000, 'image/png'),
            ])
            ->assertSessionHasErrors('navbar_logo')
            ->assertSessionHas('flash.title', 'Gambar Terlalu Besar');
    }
}
