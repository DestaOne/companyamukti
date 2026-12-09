<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Mengisi foto galeri awal dari config/galeri.php. Foto yang sudah ada (berdasarkan file) dilewati,
     * foto baru ditaruh di urutan paling akhir, jadi aman dijalankan ulang.
     */
    public function run(): void
    {
        $position = (int) GalleryPhoto::max('position');

        foreach (config('galeri.photos') as $photo) {
            if (GalleryPhoto::where('image', $photo['src'])->exists()) {
                continue;
            }

            GalleryPhoto::create([
                'title' => $photo['title'],
                'image' => $photo['src'],
                'full_image' => $photo['full'] ?? null,
                'position' => ++$position,
            ]);
        }
    }
}
