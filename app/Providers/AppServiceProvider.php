<?php

namespace App\Providers;

use App\Services\ActivityLogService;
use App\Services\BrandService;
use App\Services\CompanyProfileService;
use App\Services\MessageService;
use App\Services\NotificationService;
use App\Services\SeoService;
use App\Services\ServiceItemService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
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
        // Satu instance per request agar logo hanya dibaca sekali dari database
        $this->app->scoped(BrandService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Catat login, logout, dan gagal login ke log aktivitas
        Event::listen(Login::class, fn (Login $event) => app(ActivityLogService::class)->recordAuth('login', $event->user->getAuthIdentifier(), ipAddress: request()->ip()));
        Event::listen(Logout::class, fn (Logout $event) => app(ActivityLogService::class)->recordAuth('logout', $event->user?->getAuthIdentifier(), ipAddress: request()->ip()));
        Event::listen(Failed::class, fn (Failed $event) => app(ActivityLogService::class)->recordAuth('failed', null, $event->credentials['email'] ?? null, request()->ip()));

        // Batas kirim pesan per IP (config/contact.php). Bila terlampaui, kembali ke form dengan pesan yang ramah
        RateLimiter::for('contact', fn (Request $request) => Limit::perMinutes(config('contact.window_minutes'), config('contact.max_messages'))
            ->by($request->ip())
            ->response(fn () => redirect()->to(route('tentang').'#kontak')->withInput()
                ->with('error', 'Anda sudah mencapai batas pengiriman pesan. Silakan coba lagi nanti.')));

        // Logo dan favicon yang diatur di admin dipakai semua layout dan komponen logo
        View::composer(['layouts.*', 'components.ui.logo'], fn ($view) => $view->with('brand', app(BrandService::class)->urls()));

        // Data terstruktur (JSON-LD) untuk mesin pencari, dibangun dari profil perusahaan
        View::composer('components.web.json-ld', fn ($view) => $view->with('schema', app(SeoService::class)->organizationSchema()));

        // Footer publik memakai kontak yang diedit di admin
        View::composer('components.web.footer', fn ($view) => $view->with([
            'company' => app(CompanyProfileService::class)->get(),
            'services' => app(ServiceItemService::class)->footerList()->chunk(5), // 5 layanan per kolom
        ]));

        // Menu sidebar admin diambil dari config agar layout tidak berisi data
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $notifications = app(NotificationService::class);
            $unreadActivities = app(ActivityLogService::class)->unreadCount($user);
            $unreadMessages = app(MessageService::class)->unreadCount();

            $view->with([
                'notificationCount' => $unreadActivities + $unreadMessages,
                'notifications' => $notifications->latest($user),
                'adminMenu' => collect(config('admin.sections'))->map(fn (array $item, string $key) => [
                    'group' => $item['group'],
                    'label' => $item['label'],
                    'icon' => $item['icon'],
                    'url' => route($item['route']),
                    'active' => Str::is($item['active'], $this->activeRouteName()),
                    'dot' => ($key === 'aktivitas' && $unreadActivities > 0) || ($key === 'pesan' && $unreadMessages > 0), // penanda yang baru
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
