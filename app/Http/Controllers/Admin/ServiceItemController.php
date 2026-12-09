<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceItemRequest;
use App\Http\Requests\Admin\UpdateServiceItemRequest;
use App\Models\ServiceItem;
use App\Services\HomeSectionService;
use App\Services\ServiceCategoryService;
use App\Services\ServiceItemService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class ServiceItemController extends Controller
{
    public function __construct(
        private ServiceItemService $serviceItemService,
        private ServiceCategoryService $categoryService,
        private HomeSectionService $homeSectionService,
    ) {}

    public function index(): View
    {
        return view('admin.service-items.index', [
            'categories' => $this->categoryService->allWithItems(),
            'services' => $this->serviceItemService->all(),
            'hero' => $this->homeSectionService->find('layanan-hero'),
            'cta' => $this->homeSectionService->find('layanan-cta'),
        ]);
    }

    public function create(): View
    {
        return view('admin.service-items.create', ['categoryOptions' => $this->categoryService->options()]);
    }

    public function store(StoreServiceItemRequest $request): RedirectResponse
    {
        try {
            $this->serviceItemService->store($request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal menambahkan layanan.'));
        }

        return redirect()->route('admin.service-items.index')->with(FlashHelper::success('Layanan berhasil ditambahkan.'));
    }

    public function edit(ServiceItem $serviceItem): View
    {
        return view('admin.service-items.edit', [
            'service' => $serviceItem,
            'categoryOptions' => $this->categoryService->options(),
        ]);
    }

    public function update(UpdateServiceItemRequest $request, ServiceItem $serviceItem): RedirectResponse
    {
        try {
            $this->serviceItemService->update($serviceItem, $request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal memperbarui layanan.'));
        }

        return redirect()->route('admin.service-items.index')->with(FlashHelper::success('Layanan berhasil diperbarui.'));
    }

    public function destroy(ServiceItem $serviceItem): RedirectResponse
    {
        try {
            $this->serviceItemService->delete($serviceItem);
        } catch (Throwable $e) {
            report($e);

            return back()->with(FlashHelper::error('Gagal menghapus layanan.'));
        }

        return redirect()->route('admin.service-items.index')->with(FlashHelper::success('Layanan berhasil dihapus.'));
    }
}
