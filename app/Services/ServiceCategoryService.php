<?php

namespace App\Services;

use App\Helpers\SlugHelper;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Collection;

class ServiceCategoryService
{
    /**
     * Seluruh kategori beserta layanannya (jumlahnya kecil, maka tidak dipaginasi).
     *
     * @return Collection<int, ServiceCategory>
     */
    public function allWithItems(): Collection
    {
        return ServiceCategory::with('items')->orderBy('id')->get();
    }

    /**
     * Pilihan untuk <select>: id => nama singkat kategori.
     *
     * @return array<int, string>
     */
    public function options(): array
    {
        return ServiceCategory::orderBy('id')->pluck('tab', 'id')->all();
    }

    public function store(array $data): ServiceCategory
    {
        return ServiceCategory::create([...$data, 'slug' => SlugHelper::unique($data['title'], ServiceCategory::class)]);
    }

    public function update(ServiceCategory $category, array $data): ServiceCategory
    {
        // Slug tidak ikut berubah agar tautan lama tetap berlaku
        $category->update($data);

        return $category;
    }
}
