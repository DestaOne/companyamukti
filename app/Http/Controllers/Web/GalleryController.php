<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GalleryPhotoService;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function __construct(private GalleryPhotoService $galleryPhotoService) {}

    public function index(): View
    {
        return view('web.galeri', ['photos' => $this->galleryPhotoService->photos()]);
    }
}
