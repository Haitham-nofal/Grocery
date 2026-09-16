<?php

namespace App\Console\Commands;

use App\Mail\DailySalesReportMail;
use App\Services\Report\DailySalesReportService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport extends Command
{
    protected $signature = 'sales:daily-report {--date=}';

    protected $description = 'Send the daily sales report to the admin';

    public function __construct(
        private DailySalesReportService $salesReportService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $date = $this->option('date');

        $report = $this->salesReportService->getReport(
            $date ? Carbon::parse($date) : now()
        );

        $adminEmail = config('mail.admin_email');

        if (! $adminEmail) {
            $this->error('Admin email is not configured.');

            return self::FAILURE;
        }

        Mail::to($adminEmail)
            ->send(new DailySalesReportMail($report));

        $this->info(
            "Daily sales report sent successfully to {$adminEmail}"
        );

        return self::SUCCESS;
    }
}
