<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TentangService;
use Illuminate\Contracts\View\View;

class TentangController extends Controller
{
    public function __construct(private TentangService $tentangService) {}

    public function index(): View
    {
        return view('admin.tentang.index', $this->tentangService->data());
    }
}
