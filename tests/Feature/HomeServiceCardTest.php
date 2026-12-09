<?php

namespace Tests\Feature;

use App\Models\ServiceItem;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeServiceCardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->put('/admin/home-service-cards', [])->assertRedirect('/login');
    }

    public function test_home_shows_existing_services_by_default(): void
    {
        $this->seed(ServiceSeeder::class);
        $first = ServiceItem::orderBy('id')->first();

        $this->get('/')->assertOk()
            ->assertSee($first->title)
            ->assertSee(route('layanan.detail', $first->slug), false);
    }

    public function test_admin_can_choose_services_for_cards(): void
    {
        $this->seed(ServiceSeeder::class);
        $ids = ServiceItem::orderByDesc('id')->limit(5)->pluck('id')->all();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.home-service-cards.update'), ['cards' => array_combine(range(1, 5), $ids)])
            ->assertRedirect(route('admin.home-sections.index'));

        $this->assertDatabaseHas('home_service_cards', ['position' => 1, 'service_item_id' => $ids[0]]);
        $this->get('/')->assertSee(ServiceItem::find($ids[0])->title);
    }

    public function test_same_service_cannot_be_chosen_twice(): void
    {
        $this->seed(ServiceSeeder::class);
        $id = ServiceItem::first()->id;

        $this->actingAs(User::factory()->create())
            ->put(route('admin.home-service-cards.update'), ['cards' => [1 => $id, 2 => $id]])
            ->assertSessionHasErrors('cards.1');
    }

    public function test_admin_preview_shows_dropdowns(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.home-sections.index'))
            ->assertOk()
            ->assertSee('name="cards[1]"', false)
            ->assertSee('name="cards[5]"', false);
    }
}
