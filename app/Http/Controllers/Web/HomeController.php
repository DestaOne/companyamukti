<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\HomeSectionService;
use App\Services\HomeServiceCardService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(private HomeSectionService $homeSectionService, private HomeServiceCardService $homeServiceCardService) {}

    public function index(): View
    {
        return view('web.home', [...$this->homeSectionService->forPublic(), 'serviceCards' => $this->homeServiceCardService->forPublic()]);
    }
}
