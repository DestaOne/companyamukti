<?php

namespace Tests\Feature;

use Database\Seeders\GallerySeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_shows_company_contact(): void
    {
        $this->get(route('tentang'))
            ->assertOk()
            ->assertSee(config('company.email'));
    }

    public function test_gallery_page_shows_every_photo(): void
    {
        $this->seed(GallerySeeder::class);
        $response = $this->get(route('galeri'))->assertOk();

        foreach (config('galeri.photos') as $photo) {
            $response->assertSee($photo['title']);
        }
    }

    public function test_services_page_lists_every_category(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->get(route('layanan'))->assertOk();

        foreach (config('layanan') as $category) {
            $response->assertSee($category['tab']);
        }
    }
}
