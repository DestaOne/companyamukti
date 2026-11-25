<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Mengisi kategori dan layanan awal dari config/layanan.php (aman dijalankan ulang).
     */
    public function run(): void
    {
        foreach (config('layanan') as $data) {
            $category = ServiceCategory::updateOrCreate(
                ['slug' => $data['slug']],
                ['title' => $data['title'], 'tab' => $data['tab'], 'icon' => $data['icon']],
            );

            foreach ($data['services'] as $service) {
                $category->items()->updateOrCreate(
                    ['slug' => $service['slug']],
                    collect($service)->only(['title', 'description', 'products', 'image'])->all(),
                );
            }
        }
    }
}
