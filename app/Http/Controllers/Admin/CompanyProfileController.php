<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCompanyProfileRequest;
use App\Services\CompanyProfileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class CompanyProfileController extends Controller
{
    public function __construct(private CompanyProfileService $companyProfileService) {}

    public function edit(): View
    {
        return view('admin.company-profile.edit', ['profile' => $this->companyProfileService->get()]);
    }

    public function update(UpdateCompanyProfileRequest $request): RedirectResponse
    {
        try {
            $this->companyProfileService->update($request->validated());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal memperbarui kontak.'));
        }

        return redirect()->route('admin.tentang.index')
            ->with(FlashHelper::success('Kontak berhasil diperbarui.'));
    }
}
