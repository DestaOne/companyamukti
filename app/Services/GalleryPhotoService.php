<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class GalleryPhotoService
{
    /**
     * Semua foto berurutan, lengkap dengan ukuran tile bento (tile_class) sesuai posisinya.
     * Pengecualian paginate(): bento grid harus tampil utuh dan jumlah foto kecil.
     *
     * @return Collection<int, GalleryPhoto>
     */
    public function photos(): Collection
    {
        $tiles = config('galeri.tiles');

        return GalleryPhoto::orderBy('position')->orderBy('id')->get()
            ->each(fn (GalleryPhoto $photo, int $i) => $photo->setAttribute('tile_class', $tiles[$i % count($tiles)]));
    }

    public function count(): int
    {
        return GalleryPhoto::count();
    }

    public function store(array $data, UploadedFile $image): GalleryPhoto
    {
        $path = UploadHelper::store($image, 'gallery');

        try {
            return GalleryPhoto::create([...$data, 'image' => $path, 'position' => (GalleryPhoto::max('position') ?? 0) + 1]);
        } catch (Throwable $e) {
            UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }
    }

    public function update(GalleryPhoto $photo, array $data): GalleryPhoto
    {
        $photo->update($data);

        return $photo;
    }

    public function delete(GalleryPhoto $photo): void
    {
        $photo->delete();

        // Gambar bawaan di public/images tidak dihapus
        foreach ([$photo->image, $photo->full_image] as $path) {
            if ($path && ! str_starts_with($path, 'images/')) {
                UploadHelper::delete($path);
            }
        }
    }

    /**
     * Simpan urutan baru. Memakai query langsung (bukan model) agar tidak mencatat satu log per foto.
     *
     * @param  list<int|string>  $ids  id foto sesuai urutan baru
     */
    public function reorder(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            foreach (array_values($ids) as $index => $id) {
                GalleryPhoto::whereKey($id)->update(['position' => $index + 1]);
            }
        });
    }
}
