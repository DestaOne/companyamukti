<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomeServiceCardsRequest;
use App\Services\HomeServiceCardService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class HomeServiceCardController extends Controller
{
    public function __construct(private HomeServiceCardService $homeServiceCardService) {}

    public function update(UpdateHomeServiceCardsRequest $request): RedirectResponse
    {
        try {
            $this->homeServiceCardService->update($request->validated('cards'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal memperbarui layanan Home.'));
        }

        return redirect()->route('admin.home-sections.index')
            ->with(FlashHelper::success('Layanan di Home berhasil diperbarui.'));
    }
}
