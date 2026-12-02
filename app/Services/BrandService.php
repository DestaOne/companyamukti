<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\BrandSetting;
use Illuminate\Http\UploadedFile;
use Throwable;

class BrandService
{
    private ?BrandSetting $setting = null;

    /**
     * URL semua logo: gambar upload admin, atau gambar bawaan bila belum pernah diganti.
     *
     * @return array<string, string>
     */
    public function urls(): array
    {
        return collect(config('brand.slots'))
            ->map(fn (array $slot, string $key) => $this->url($key))
            ->all();
    }

    public function url(string $slot): string
    {
        $path = $this->setting()->{$slot};

        return $path ? asset('storage/'.$path) : asset(config("brand.slots.{$slot}.default"));
    }

    public function isCustom(string $slot): bool
    {
        return filled($this->setting()->{$slot});
    }

    public function update(string $slot, UploadedFile $image): BrandSetting
    {
        $setting = $this->setting();
        $oldPath = $setting->{$slot};
        $newPath = UploadHelper::store($image, config('brand.directory'));

        try {
            $setting->fill([$slot => $newPath])->save();
        } catch (Throwable $e) {
            UploadHelper::delete($newPath); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }

        UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil

        return $setting;
    }

    /**
     * Kembalikan logo ke bawaan: kosongkan kolom dan hapus file upload.
     */
    public function reset(string $slot): void
    {
        $setting = $this->setting();
        $oldPath = $setting->{$slot};

        if (blank($oldPath)) {
            return;
        }

        $setting->fill([$slot => null])->save();
        UploadHelper::delete($oldPath);
    }

    // Hanya ada satu baris pengaturan; dibaca sekali per request
    private function setting(): BrandSetting
    {
        return $this->setting ??= BrandSetting::first() ?? new BrandSetting;
    }
}
