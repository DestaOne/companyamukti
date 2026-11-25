<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\HomeSection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Throwable;

class HomeSectionService
{
    /**
     * Semua bagian Home (isi database, atau isi bawaan config bila belum diedit), diindeks dengan key.
     *
     * @return Collection<string, HomeSection>
     */
    public function all(): Collection
    {
        $saved = HomeSection::whereIn('key', $this->keys())->get()->keyBy('key');

        return collect($this->keys())->mapWithKeys(fn (string $key) => [$key => $this->resolve($key, $saved->get($key))]);
    }

    public function find(string $key): HomeSection
    {
        return $this->resolve($key, HomeSection::firstWhere('key', $key));
    }

    /**
     * Konfigurasi bagian (label dan kolom yang bisa diedit).
     */
    public function definition(string $key): array
    {
        return config("home.sections.{$key}");
    }

    /**
     * Data siap pakai untuk halaman Home publik.
     *
     * @return array<string, mixed>
     */
    public function forPublic(): array
    {
        $sections = $this->all();

        return [
            'hero' => $sections['hero'],
            'servicesHeading' => $sections['services'],
            'advantagesHeading' => $sections['advantages'],
            'advantageItems' => collect(['advantage-1', 'advantage-2', 'advantage-3'])
                ->map(fn (string $key) => [
                    'title' => $sections[$key]->title,
                    'description' => $sections[$key]->description,
                    'image' => $sections[$key]->image_url,
                    'icon' => config("home.sections.{$key}.icon"),
                ])->all(),
            'cta' => $sections['cta'],
        ];
    }

    public function update(string $key, array $data, ?UploadedFile $image = null): HomeSection
    {
        $oldPath = HomeSection::firstWhere('key', $key)?->image;
        $newPath = $image ? UploadHelper::store($image, 'home') : null;

        try {
            $section = HomeSection::updateOrCreate(['key' => $key], $newPath ? [...$data, 'image' => $newPath] : $data);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }

        if ($newPath) {
            UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil
        }

        return $section;
    }

    /**
     * @return list<string>
     */
    private function keys(): array
    {
        return array_keys(config('home.sections'));
    }

    private function resolve(string $key, ?HomeSection $saved): HomeSection
    {
        $defaults = config("home.sections.{$key}");
        $section = $saved ?? new HomeSection([
            'key' => $key,
            'title' => $defaults['title'],
            'description' => $defaults['description'] ?? null,
        ]);

        // Teks tombol kosong memakai teks bawaan agar tombol tidak pernah tampil tanpa label
        $section->button_text = $section->button_text ?: ($defaults['button_text'] ?? null);
        $section->secondary_button_text = $section->secondary_button_text ?: ($defaults['secondary_button_text'] ?? null);

        // Gambar bawaan dipakai selama belum pernah diganti (tidak disimpan ke database)
        $section->image ??= $defaults['image'] ?? null;

        return $section;
    }
}
