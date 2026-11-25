<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\HomeSectionService;
use App\Services\LayananService;
use App\Services\ServiceCategoryService;
use Illuminate\Contracts\View\View;

class LayananController extends Controller
{
    public function __construct(
        private LayananService $layananService,
        private ServiceCategoryService $categoryService,
        private HomeSectionService $homeSectionService,
    ) {}

    public function index(): View
    {
        return view('web.layanan', [
            'categories' => $this->categoryService->allWithItems(),
            'hero' => $this->homeSectionService->find('layanan-hero'),
            'cta' => $this->homeSectionService->find('layanan-cta'),
        ]);
    }

    public function show(string $slug): View
    {
        return view('web.layanan-detail', ['service' => $this->layananService->findBySlug($slug)]);
    }
}
