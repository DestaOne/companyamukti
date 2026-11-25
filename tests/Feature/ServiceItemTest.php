<?php

namespace Tests\Feature;

use App\Models\ServiceCategory;
use App\Models\ServiceItem;
use App\Models\User;
use Database\Seeders\LayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceItemTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->post('/admin/layanan-kategori', [])->assertRedirect('/login');
        $this->delete('/admin/layanan/1')->assertRedirect('/login');
    }

    public function test_index_shows_categories_and_services(): void
    {
        $this->seed(LayananSeeder::class);
        $category = ServiceCategory::first();

        $this->admin()->get(route('admin.service-items.index'))
            ->assertOk()
            ->assertSee($category->tab)
            ->assertSee(route('admin.service-categories.create'), false)
            ->assertSee(ServiceItem::latest('id')->first()->title)
            ->assertSee(ServiceItem::oldest('id')->first()->title) // semua layanan dimuat, tanpa pindah halaman
            ->assertSee('data-search', false);
    }

    public function test_category_can_be_created_and_updated(): void
    {
        $icon = array_key_first(config('admin.category_icons'));

        $this->admin()->post(route('admin.service-categories.store'), ['title' => 'Kategori Baru', 'tab' => 'Baru', 'icon' => $icon])
            ->assertRedirect(route('admin.service-items.index'));

        $category = ServiceCategory::firstWhere('slug', 'kategori-baru');
        $this->assertNotNull($category);

        $this->admin()->put(route('admin.service-categories.update', $category), ['title' => 'Kategori Baru', 'tab' => 'Diubah', 'icon' => $icon])
            ->assertRedirect(route('admin.service-items.index'));

        $this->assertSame('Diubah', $category->fresh()->tab);
    }

    public function test_category_rejects_unknown_icon(): void
    {
        $this->admin()->post(route('admin.service-categories.store'), ['title' => 'x', 'tab' => 'x', 'icon' => 'bukan-ikon'])
            ->assertSessionHasErrors('icon');
    }

    public function test_service_can_be_created_updated_and_deleted(): void
    {
        Storage::fake('public');
        $category = ServiceCategory::create(['slug' => 'k', 'title' => 'K', 'tab' => 'K', 'icon' => 'x']);

        $this->admin()->post(route('admin.service-items.store'), [
            'service_category_id' => $category->id,
            'title' => 'Layanan Uji',
            'description' => 'Deskripsi uji.',
            'products' => "Satu\n\nDua",
            'image' => UploadedFile::fake()->image('a.jpg'),
        ])->assertRedirect(route('admin.service-items.index'));

        $service = ServiceItem::firstWhere('slug', 'layanan-uji');
        $this->assertSame(['Satu', 'Dua'], $service->products);
        Storage::disk('public')->assertExists($service->image);
        $oldImage = $service->image;

        $this->admin()->put(route('admin.service-items.update', $service), [
            'service_category_id' => $category->id,
            'title' => 'Judul Baru',
            'description' => 'Deskripsi baru.',
            'image' => UploadedFile::fake()->image('b.jpg'),
        ])->assertRedirect(route('admin.service-items.index'));

        $service->refresh();
        $this->assertSame('Judul Baru', $service->title);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($service->image);

        $this->admin()->delete(route('admin.service-items.destroy', $service))
            ->assertRedirect(route('admin.service-items.index'));

        $this->assertModelMissing($service);
        Storage::disk('public')->assertMissing($service->image);
    }

    public function test_service_requires_image_on_create(): void
    {
        $category = ServiceCategory::create(['slug' => 'k', 'title' => 'K', 'tab' => 'K', 'icon' => 'x']);

        $this->admin()->post(route('admin.service-items.store'), [
            'service_category_id' => $category->id,
            'title' => 'Tanpa Gambar',
            'description' => 'x',
        ])->assertSessionHasErrors('image');
    }

    public function test_cta_can_be_edited_and_shows_on_public_page(): void
    {
        $this->seed(LayananSeeder::class);

        $this->admin()->get(route('admin.service-items.index'))
            ->assertSee(route('admin.home-sections.edit', 'layanan-cta'), false);

        $this->admin()->put(route('admin.home-sections.update', 'layanan-cta'), ['title' => 'Ajakan Baru Layanan'])
            ->assertRedirect(route('admin.service-items.index'));

        $this->get(route('layanan'))->assertSee('Ajakan Baru Layanan');
        $this->get(route('home'))->assertDontSee('Ajakan Baru Layanan');
    }

    public function test_hero_can_be_edited_and_shows_on_public_page(): void
    {
        $this->seed(LayananSeeder::class);

        $this->admin()->get(route('admin.service-items.index'))
            ->assertSee(route('admin.home-sections.edit', 'layanan-hero'), false);

        $this->admin()->put(route('admin.home-sections.update', 'layanan-hero'), ['title' => 'Hero Layanan Baru', 'description' => 'Deskripsi hero baru.'])
            ->assertRedirect(route('admin.service-items.index'));

        $this->get(route('layanan'))->assertSee('Hero Layanan Baru')->assertSee('Deskripsi hero baru.');
        $this->get(route('home'))->assertDontSee('Hero Layanan Baru');
    }
}
