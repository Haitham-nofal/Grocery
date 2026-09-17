<?php

namespace App\Http\Controllers\Admin;

use App\Factories\Admin\AdminDashboardFactory;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected AdminDashboardFactory $dashboardFactory
    ) {}

    /**
     * Display the main Admin Dashboard overview.
     */
    public function index(): View
    {
        $data = $this->dashboardFactory->getOverviewData();

        return view('admin.dashboard.index', $data);
    }
}
