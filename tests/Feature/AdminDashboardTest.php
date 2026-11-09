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
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/layanan')->assertRedirect('/login');
    }

    public function test_dashboard_and_menu_sections_render_for_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Overview');

        foreach (['home', 'layanan', 'tentang', 'galeri'] as $section) {
            $this->actingAs($user)->get("/dashboard/{$section}")->assertOk();
        }

        $this->actingAs($user)->get('/dashboard/lain')->assertNotFound();
    }
}
