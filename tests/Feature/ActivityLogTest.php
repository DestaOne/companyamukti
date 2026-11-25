<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/aktivitas')->assertRedirect('/login');
    }

    public function test_login_logout_and_failed_login_are_recorded(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->post('/logout');

        $this->assertDatabaseHas('activity_logs', ['action' => 'failed', 'location' => 'Login']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'login', 'user_id' => $user->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'logout', 'user_id' => $user->id]);
    }

    public function test_data_changes_are_recorded_with_description_and_location(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.home-sections.update', 'tentang-vision'), ['title' => 'Visi Baru', 'description' => 'Isi']);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'description' => 'Menambah bagian halaman: Visi Baru',
            'location' => 'Tentang',
        ]);
    }

    public function test_activity_page_lists_entries(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('admin.home-sections.update', 'layanan-hero'), ['title' => 'Hero Baru']);

        $this->actingAs($user)->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee('Menambah bagian halaman: Hero Baru')
            ->assertSee('Layanan');

        $this->assertSame(1, ActivityLog::where('action', 'created')->count());
    }

    public function test_new_activity_shows_red_dot_and_count_until_activity_page_is_opened(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('admin.home-sections.index'))->assertDontSee('data-notif-dot', false);

        app(ActivityLogService::class)->recordAuth('failed', null, 'a@b.test');
        app(ActivityLogService::class)->recordAuth('failed', null, 'c@d.test');

        $this->get(route('admin.home-sections.index'))
            ->assertSee('data-notif-dot', false)
            ->assertSee('data-notif-count', false)
            ->assertSee('2 belum dibaca')
            ->assertSee('Gagal login (a@b.test)')
            ->assertSee('Gagal login (c@d.test)');

        $this->get(route('admin.activities.index'))->assertOk();

        $this->get(route('admin.home-sections.index'))
            ->assertDontSee('data-notif-dot', false)
            ->assertDontSee('data-notif-count', false)
            ->assertDontSee('Gagal login (a@b.test)')
            ->assertSee('Tidak ada notifikasi baru.');
    }
}
