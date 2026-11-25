<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/layanan')->assertRedirect('/login');
    }

    public function test_dashboard_and_menu_sections_render_for_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk()->assertSee('Overview');

        $this->actingAs($user)->get('/admin/home-sections')->assertOk();
        $this->actingAs($user)->get('/admin/layanan')->assertOk();

        $this->actingAs($user)->get('/admin/tentang')->assertOk();
        $this->actingAs($user)->get('/admin/galeri')->assertOk();

        $this->actingAs($user)->get('/admin/lain')->assertNotFound();
    }
}
