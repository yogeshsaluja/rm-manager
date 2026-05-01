<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateMonthlyBillsCommand extends Command
{
    protected $signature = 'bills:generate-monthly {--year=} {--month=} {--due-day=5}';

    protected $description = 'Generate monthly bills for all tenants for a calendar month';

    public function handle(BillingService $billing): int
    {
        $now = Carbon::now();
        $year = (int) ($this->option('year') ?: $now->year);
        $month = (int) ($this->option('month') ?: $now->month);
        $dueDay = (int) $this->option('due-day');

        $result = $billing->generateMonthlyBills($year, $month, $dueDay, []);

        $this->info("Created: {$result['created']}, skipped: {$result['skipped']}");

        return self::SUCCESS;
    }
}
