<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AnalyticsReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected AnalyticsReportService $reportService
    ) {}

    public function sales(Request $request): View
    {
        $period = $request->query('period', 'monthly');
        $report = $this->reportService->getSalesReports($period);

        return view('admin.reports.sales', compact('report', 'period'));
    }

    public function orders(): View
    {
        $report = $this->reportService->getOrdersReports();

        return view('admin.reports.orders', compact('report'));
    }

    public function inventory(): View
    {
        $report = $this->reportService->getInventoryReports();

        return view('admin.reports.inventory', compact('report'));
    }

    public function deliverySla(): View
    {
        $report = $this->reportService->getDeliverySlaReports();

        return view('admin.reports.delivery-sla', compact('report'));
    }

    public function customers(): View
    {
        $report = $this->reportService->getCustomerReports();

        return view('admin.reports.customers', compact('report'));
    }
}
