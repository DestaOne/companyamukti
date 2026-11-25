<?php

namespace App\Providers;

use App\Services\ActivityLogService;
use App\Services\CompanyProfileService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Catat login, logout, dan gagal login ke log aktivitas
        Event::listen(Login::class, fn (Login $event) => app(ActivityLogService::class)->recordAuth('login', $event->user->getAuthIdentifier()));
        Event::listen(Logout::class, fn (Logout $event) => app(ActivityLogService::class)->recordAuth('logout', $event->user?->getAuthIdentifier()));
        Event::listen(Failed::class, fn (Failed $event) => app(ActivityLogService::class)->recordAuth('failed', null, $event->credentials['email'] ?? null));

        // Footer publik memakai kontak yang diedit di admin
        View::composer('components.web.footer', fn ($view) => $view->with('company', app(CompanyProfileService::class)->get()));

        // Menu sidebar admin diambil dari config agar layout tidak berisi data
        View::composer('layouts.app', function ($view) {
            $activityLogs = app(ActivityLogService::class);
            $unread = $activityLogs->unreadCount(auth()->user());

            $view->with([
                'unreadActivities' => $unread,
                'notifications' => $activityLogs->unread(auth()->user()),
                'adminMenu' => collect(config('admin.sections'))->map(fn (array $item, string $key) => [
                    'group' => $item['group'],
                    'label' => $item['label'],
                    'icon' => $item['icon'],
                    'url' => route($item['route']),
                    'active' => Str::is($item['active'], $this->activeRouteName()),
                    'dot' => $key === 'aktivitas' && $unread > 0, // penanda kegiatan baru
                ])->groupBy('group')->map(fn ($items, string $group) => [
                    'label' => $group,
                    'items' => $items->values()->all(),
                ])->values()->all(),
            ]);
        });
    }

    /**
     * Nama route yang menentukan menu sidebar aktif. Form edit bagian halaman dipakai bersama
     * semua menu, jadi menu aktifnya mengikuti halaman asal bagian tersebut ('return' di config/home.php).
     */
    private function activeRouteName(): string
    {
        $route = request()->route();

        if ($route?->getName() === 'admin.home-sections.edit') {
            return config('home.sections.'.$route->parameter('key').'.return', 'admin.home-sections.index');
        }

        return (string) $route?->getName();
    }
}
