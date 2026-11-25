<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomeSectionRequest;
use App\Services\HomeSectionService;
use App\Services\HomeServiceCardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class HomeSectionController extends Controller
{
    public function __construct(private HomeSectionService $homeSectionService, private HomeServiceCardService $homeServiceCardService) {}

    public function index(): View
    {
        return view('admin.home-sections.index', [
            'sections' => $this->homeSectionService->all(),
            'serviceSlots' => $this->homeServiceCardService->slots(),
            'serviceChoices' => $this->homeServiceCardService->choices(),
        ]);
    }

    public function edit(string $key): View
    {
        return view('admin.home-sections.edit', [
            'section' => $this->homeSectionService->find($key),
            'definition' => $this->homeSectionService->definition($key),
            'backUrl' => $this->backUrl($key),
        ]);
    }

    public function update(UpdateHomeSectionRequest $request, string $key): RedirectResponse
    {
        try {
            $this->homeSectionService->update($key, $request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal memperbarui bagian.'));
        }

        return redirect($this->backUrl($key))
            ->with(FlashHelper::success('Bagian berhasil diperbarui.'));
    }

    private function backUrl(string $key): string
    {
        return route($this->homeSectionService->definition($key)['return'] ?? 'admin.home-sections.index');
    }
}
