<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminDashboardService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService
    ) {}

    /**
     * Display the main Admin Dashboard overview.
     */
    public function index(): View
    {
        $data = $this->dashboardService->getOverviewData();

        return view('admin.dashboard.index', $data);
    }
}
