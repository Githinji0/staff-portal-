<?php

namespace App\Console\Commands;

use App\Services\PayrollService;
use Illuminate\Console\Command;

class GeneratePayroll extends Command
{
    protected $signature = 'payroll:generate {year? : The year (default: current)} {month? : The month (default: current)}';
    protected $description = 'Generate payslips for all employees with salary structures';

    public function handle(PayrollService $payroll): void
    {
        $year = (int) ($this->argument('year') ?? now()->year);
        $month = (int) ($this->argument('month') ?? now()->month);

        $this->info("Generating payroll for {$year}-{$month}...");

        $result = $payroll->generate($year, $month);

        $this->info("Generated {$result['generated']} payslip(s) for {$result['period']}.");

        foreach ($result['errors'] as $error) {
            $this->error($error);
        }

        if ($result['generated'] > 0) {
            $published = $payroll->publish($year, $month);
            $this->info("Published {$published} payslip(s).");
        }
    }
}
