<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\HomeSectionService;
use App\Services\ServiceCategoryService;
use App\Services\ServiceItemService;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceItemService $serviceItemService,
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
        return view('web.layanan-detail', ['service' => $this->serviceItemService->findBySlug($slug)]);
    }
}
