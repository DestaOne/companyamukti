<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index(Request $request): View
    {
        $activities = $this->activityLogService->paginate();

        // Membuka halaman ini menandai semua kegiatan sebagai sudah dilihat
        $this->activityLogService->markAsRead($request->user());

        return view('admin.activities.index', ['activities' => $activities]);
    }
}
