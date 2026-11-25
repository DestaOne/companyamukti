<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceCategoryRequest;
use App\Http\Requests\Admin\UpdateServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Services\ServiceCategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class ServiceCategoryController extends Controller
{
    public function __construct(private ServiceCategoryService $categoryService) {}

    public function create(): View
    {
        return view('admin.service-categories.create');
    }

    public function store(StoreServiceCategoryRequest $request): RedirectResponse
    {
        try {
            $this->categoryService->store($request->validated());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal menambahkan kategori.'));
        }

        return redirect()->route('admin.service-items.index')->with(FlashHelper::success('Kategori berhasil ditambahkan.'));
    }

    public function edit(ServiceCategory $serviceCategory): View
    {
        return view('admin.service-categories.edit', ['category' => $serviceCategory]);
    }

    public function update(UpdateServiceCategoryRequest $request, ServiceCategory $serviceCategory): RedirectResponse
    {
        try {
            $this->categoryService->update($serviceCategory, $request->validated());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal memperbarui kategori.'));
        }

        return redirect()->route('admin.service-items.index')->with(FlashHelper::success('Kategori berhasil diperbarui.'));
    }
}
