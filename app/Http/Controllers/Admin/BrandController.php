<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBrandLogoRequest;
use App\Services\BrandService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class BrandController extends Controller
{
    public function __construct(private BrandService $brandService) {}

    public function index(): View
    {
        return view('admin.brand.index', [
            'slots' => collect(config('brand.slots'))->map(fn (array $slot, string $key) => [
                ...$slot,
                'key' => $key,
                'url' => $this->brandService->url($key),
                'custom' => $this->brandService->isCustom($key),
            ]),
        ]);
    }

    public function update(UpdateBrandLogoRequest $request, string $slot): RedirectResponse
    {
        try {
            $this->brandService->update($slot, $request->file($slot));
        } catch (Throwable $e) {
            report($e);

            return back()->with(FlashHelper::error('Gagal mengganti logo.'));
        }

        return back()->with(FlashHelper::success(config("brand.slots.{$slot}.label").' berhasil diganti.'));
    }

    public function destroy(string $slot): RedirectResponse
    {
        try {
            $this->brandService->reset($slot);
        } catch (Throwable $e) {
            report($e);

            return back()->with(FlashHelper::error('Gagal mengembalikan logo.'));
        }

        return back()->with(FlashHelper::success(config("brand.slots.{$slot}.label").' dikembalikan ke semula.'));
    }
}
