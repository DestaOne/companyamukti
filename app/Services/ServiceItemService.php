<?php

namespace App\Services;

use App\Helpers\SlugHelper;
use App\Helpers\UploadHelper;
use App\Models\ServiceItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Throwable;

class ServiceItemService
{
    /**
     * Semua layanan sekaligus. Pengecualian paginate() yang disetujui lead: tabel admin
     * menyaring langsung di browser dan jumlah layanan kecil.
     *
     * @return Collection<int, ServiceItem>
     */
    public function all(): Collection
    {
        return ServiceItem::with('category')->latest('id')->get();
    }

    /**
     * Daftar layanan untuk footer, berurutan menurut kategori. Tanpa paginate karena hanya memuat slug dan judul.
     *
     * @return Collection<int, ServiceItem>
     */
    public function footerList(): Collection
    {
        return ServiceItem::orderBy('service_category_id')->orderBy('id')->get(['id', 'slug', 'title']);
    }

    /**
     * Slug dan tanggal ubah semua layanan untuk sitemap. Tanpa paginate karena hanya dua kolom.
     *
     * @return Collection<int, ServiceItem>
     */
    public function sitemapList(): Collection
    {
        return ServiceItem::orderBy('id')->get(['slug', 'updated_at']);
    }

    /**
     * Layanan terbaru untuk ringkasan dashboard.
     *
     * @return Collection<int, ServiceItem>
     */
    public function recent(int $limit): Collection
    {
        return ServiceItem::with('category')->latest('id')->limit($limit)->get();
    }

    public function count(): int
    {
        return ServiceItem::count();
    }

    public function findBySlug(string $slug): ServiceItem
    {
        return ServiceItem::with('category')->where('slug', $slug)->firstOrFail();
    }

    public function store(array $data, UploadedFile $image): ServiceItem
    {
        $path = UploadHelper::store($image, 'services');

        try {
            return ServiceItem::create($this->payload($data) + [
                'slug' => SlugHelper::unique($data['title'], ServiceItem::class),
                'image' => $path,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }
    }

    public function update(ServiceItem $service, array $data, ?UploadedFile $image = null): ServiceItem
    {
        $oldPath = $service->image;
        $newPath = $image ? UploadHelper::store($image, 'services') : null;

        try {
            $service->update($this->payload($data) + ($newPath ? ['image' => $newPath] : []));
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath && ! str_starts_with($oldPath, 'images/')) {
            UploadHelper::delete($oldPath); // gambar bawaan di public/images tidak dihapus
        }

        return $service;
    }

    public function delete(ServiceItem $service): void
    {
        $service->delete();

        if (! str_starts_with($service->image, 'images/')) {
            UploadHelper::delete($service->image);
        }
    }

    /**
     * Produk diketik satu per baris; disimpan sebagai array.
     */
    private function payload(array $data): array
    {
        $products = preg_split('/\R/', (string) ($data['products'] ?? ''));

        return [...$data, 'products' => array_values(array_filter(array_map('trim', $products)))];
    }
}
