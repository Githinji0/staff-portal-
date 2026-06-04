<?php

namespace App\Services;

use App\Models\User;
use App\Models\PaySlip;
use App\Models\PayslipItem;
use App\Models\SalaryStructure;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function generate(int $year, int $month): array
    {
        $periodStart = now()->setDate($year, $month, 1)->startOfMonth();
        $periodEnd = (clone $periodStart)->endOfMonth();
        $payPeriod = $periodStart->format('Y-m-d');
        $count = 0;
        $errors = [];

        $structures = SalaryStructure::with('user')->get();

        foreach ($structures as $structure) {
            DB::beginTransaction();
            try {
                $exists = PaySlip::where('user_id', $structure->user_id)
                    ->whereYear('pay_period', $year)
                    ->whereMonth('pay_period', $month)
                    ->exists();

                if ($exists) {
                    DB::rollBack();
                    continue;
                }

                $baseSalary = (float) $structure->base_salary;
                $cycleMultiplier = match ($structure->payment_cycle) {
                    'monthly' => 1 / 12,
                    'bi-weekly' => 1 / 26,
                    'weekly' => 1 / 52,
                };

                $grossPay = round($baseSalary * $cycleMultiplier, 2);

                $taxDeduction = round($grossPay * 0.20, 2);
                $sssDeduction = round($grossPay * 0.045, 2);
                $healthDeduction = round(min($grossPay * 0.025, 250), 2);
                $totalDeductions = round($taxDeduction + $sssDeduction + $healthDeduction, 2);
                $netPay = round($grossPay - $totalDeductions, 2);

                $payslip = PaySlip::create([
                    'user_id' => $structure->user_id,
                    'pay_period' => $payPeriod,
                    'gross_pay' => $grossPay,
                    'deductions' => $totalDeductions,
                    'net_pay' => $netPay,
                    'status' => 'draft',
                ]);

                PayslipItem::create(['payslip_id' => $payslip->id, 'name' => 'Base Salary', 'type' => 'allowance', 'amount' => $grossPay]);
                PayslipItem::create(['payslip_id' => $payslip->id, 'name' => 'Tax Withholding (20%)', 'type' => 'deduction', 'amount' => $taxDeduction]);
                PayslipItem::create(['payslip_id' => $payslip->id, 'name' => 'Social Security (4.5%)', 'type' => 'deduction', 'amount' => $sssDeduction]);
                PayslipItem::create(['payslip_id' => $payslip->id, 'name' => 'Health Insurance', 'type' => 'deduction', 'amount' => $healthDeduction]);

                ActivityLog::create([
                    'user_id' => 1,
                    'action' => 'PAYROLL_GENERATE',
                    'subject_type' => PaySlip::class,
                    'subject_id' => $payslip->id,
                    'properties' => ['user_id' => $structure->user_id, 'period' => $payPeriod, 'net' => $netPay],
                ]);

                DB::commit();
                $count++;
            } catch (\Throwable $e) {
                DB::rollBack();
                $errors[] = "User {$structure->user_id}: {$e->getMessage()}";
            }
        }

        return ['generated' => $count, 'errors' => $errors, 'period' => $periodStart->format('F Y')];
    }

    public function publish(int $year, int $month): int
    {
        return PaySlip::whereYear('pay_period', $year)
            ->whereMonth('pay_period', $month)
            ->where('status', 'draft')
            ->update(['status' => 'published']);
    }
}
