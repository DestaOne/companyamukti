<?php

namespace Tests\Feature;

use App\Models\ServiceItem;
use Database\Seeders\LayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_have_seo_tags(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('application/ld+json', false);
    }

    public function test_admin_and_login_pages_are_noindex(): void
    {
        $this->get(route('login'))->assertSee('noindex', false);
    }

    public function test_sitemap_lists_pages_and_services(): void
    {
        $this->seed(LayananSeeder::class);
        $slug = ServiceItem::first()->slug;

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('galeri'), false)
            ->assertSee(route('layanan.detail', $slug), false);
    }

    public function test_robots_blocks_admin_and_links_sitemap(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }
}
