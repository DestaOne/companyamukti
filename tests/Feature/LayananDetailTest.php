<?php

namespace Tests\Feature;

use Database\Seeders\LayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_service_has_a_detail_page(): void
    {
        $this->seed(LayananSeeder::class);

        foreach (config('layanan') as $category) {
            foreach ($category['services'] as $service) {
                $this->get(route('layanan.detail', $service['slug']))
                    ->assertOk()
                    ->assertSee($service['title'])
                    ->assertSee($service['description']);
            }
        }
    }

    public function test_unknown_service_returns_404(): void
    {
        $this->get('/layanan/tidak-ada')->assertNotFound();
    }
}
