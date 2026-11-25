<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\TentangService;
use Illuminate\Contracts\View\View;

class TentangController extends Controller
{
    public function __construct(private TentangService $tentangService) {}

    public function index(): View
    {
        return view('web.tentang', $this->tentangService->data());
    }
}
