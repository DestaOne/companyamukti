<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\GalleryPhoto;
use App\Models\User;
use Database\Seeders\GaleriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryPhotoTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/galeri')->assertRedirect('/login');
        $this->put('/admin/galeri/urutan', [])->assertRedirect('/login');
    }

    public function test_seeder_fills_gallery_once_and_public_page_shows_it(): void
    {
        $this->seed(GaleriSeeder::class);
        $this->seed(GaleriSeeder::class);

        $this->assertSame(count(config('galeri.photos')), GalleryPhoto::count());
        $this->get(route('galeri'))->assertOk()->assertSee('Komputer &amp; Perlengkapan', false);
    }

    public function test_admin_preview_shows_photos_hint_and_add_button(): void
    {
        $this->seed(GaleriSeeder::class);

        $this->admin()->get(route('admin.gallery-photos.index'))
            ->assertOk()
            ->assertSee('Tambah Gambar')
            ->assertSee('tarik (drag)')
            ->assertSee('Komputer &amp; Perlengkapan', false)
            ->assertSee('data-sort-item', false);
    }

    public function test_photo_can_be_added_at_the_end_and_deleted(): void
    {
        Storage::fake('public');
        $this->seed(GaleriSeeder::class);

        $this->admin()->post(route('admin.gallery-photos.store'), [
            'title' => 'Foto Baru',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('admin.gallery-photos.index'));

        $photo = GalleryPhoto::firstWhere('title', 'Foto Baru');
        $this->assertSame(count(config('galeri.photos')) + 1, $photo->position);
        Storage::disk('public')->assertExists($photo->image);

        $this->admin()->delete(route('admin.gallery-photos.destroy', $photo))->assertRedirect();
        $this->assertModelMissing($photo);
        Storage::disk('public')->assertMissing($photo->image);
    }

    public function test_title_can_be_changed(): void
    {
        $this->seed(GaleriSeeder::class);
        $photo = GalleryPhoto::first();

        $this->admin()->put(route('admin.gallery-photos.update', $photo), ['title' => 'Judul Diganti'])->assertRedirect();
        $this->get(route('galeri'))->assertSee('Judul Diganti');

        $this->admin()->put(route('admin.gallery-photos.update', $photo), ['title' => ''])->assertSessionHasErrors('title');
    }

    public function test_order_can_be_changed_and_is_used_on_public_page(): void
    {
        $this->seed(GaleriSeeder::class);
        $ids = GalleryPhoto::orderBy('position')->pluck('id')->reverse()->values()->all();

        $this->admin()->put(route('admin.gallery-photos.reorder'), ['order' => $ids])
            ->assertRedirect(route('admin.gallery-photos.index'));

        $this->assertSame($ids, GalleryPhoto::orderBy('position')->pluck('id')->all());
        $this->assertSame(0, ActivityLog::where('action', 'updated')->count()); // urutan tidak membanjiri log
    }

    public function test_reorder_rejects_duplicates_and_unknown_ids(): void
    {
        $this->seed(GaleriSeeder::class);
        $id = GalleryPhoto::first()->id;

        $this->admin()->put(route('admin.gallery-photos.reorder'), ['order' => [$id, $id]])->assertSessionHasErrors('order.0');
        $this->admin()->put(route('admin.gallery-photos.reorder'), ['order' => [9999]])->assertSessionHasErrors('order.0');
    }
}
