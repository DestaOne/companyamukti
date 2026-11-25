<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GaleriService;
use Illuminate\Contracts\View\View;

class GaleriController extends Controller
{
    public function __construct(private GaleriService $galeriService) {}

    public function index(): View
    {
        return view('web.galeri', ['photos' => $this->galeriService->photos()]);
    }
}
