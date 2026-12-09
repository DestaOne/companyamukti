<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FlashHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderGalleryPhotosRequest;
use App\Http\Requests\Admin\StoreGalleryPhotoRequest;
use App\Http\Requests\Admin\UpdateGalleryPhotoRequest;
use App\Models\GalleryPhoto;
use App\Services\GalleryPhotoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class GalleryPhotoController extends Controller
{
    public function __construct(private GalleryPhotoService $galleryPhotoService) {}

    public function index(): View
    {
        return view('admin.gallery-photos.index', ['photos' => $this->galleryPhotoService->photos()]);
    }

    public function create(): View
    {
        return view('admin.gallery-photos.create');
    }

    public function store(StoreGalleryPhotoRequest $request): RedirectResponse
    {
        try {
            $this->galleryPhotoService->store($request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal menambahkan gambar.'));
        }

        return redirect()->route('admin.gallery-photos.index')
            ->with(FlashHelper::success('Gambar berhasil ditambahkan.'));
    }

    public function update(UpdateGalleryPhotoRequest $request, GalleryPhoto $galleryPhoto): RedirectResponse
    {
        try {
            $this->galleryPhotoService->update($galleryPhoto, $request->validated());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with(FlashHelper::error('Gagal mengubah judul gambar.'));
        }

        return redirect()->route('admin.gallery-photos.index')
            ->with(FlashHelper::success('Judul gambar berhasil diubah.'));
    }

    public function reorder(ReorderGalleryPhotosRequest $request): RedirectResponse
    {
        try {
            $this->galleryPhotoService->reorder($request->validated('order'));
        } catch (Throwable $e) {
            report($e);

            return back()->with(FlashHelper::error('Gagal menyimpan urutan gambar.'));
        }

        return redirect()->route('admin.gallery-photos.index')
            ->with(FlashHelper::success('Urutan gambar berhasil disimpan.'));
    }

    public function destroy(GalleryPhoto $galleryPhoto): RedirectResponse
    {
        try {
            $this->galleryPhotoService->delete($galleryPhoto);
        } catch (Throwable $e) {
            report($e);

            return back()->with(FlashHelper::error('Gagal menghapus gambar.'));
        }

        return redirect()->route('admin.gallery-photos.index')
            ->with(FlashHelper::success('Gambar berhasil dihapus.'));
    }
}
