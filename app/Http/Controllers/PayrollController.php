<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\User;
use App\Models\PaySlip;
use App\Models\PayslipItem;
use App\Models\SalaryStructure;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole(['super-admin', 'admin']);

        $payslips = PaySlip::with('user')
            ->when(!$isAdmin, fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get()
            ->map(fn($p) => [
                'id' => $p->id, 'user' => $p->user->name, 'period' => $p->pay_period->format('M Y'),
                'pay_period' => $p->pay_period->format('Y-m'),
                'gross' => $p->gross_pay, 'deductions' => $p->deductions, 'net' => $p->net_pay,
                'status' => $p->status, 'paid_at' => $p->paid_at?->format('d M Y'),
            ]);

        $salary = SalaryStructure::where('user_id', $user->id)->first();

        $allSalaries = [];
        $employees = [];
        if ($isAdmin) {
            $allSalaries = SalaryStructure::with('user')->get()->keyBy('user_id');
            $employees = User::with('profile', 'employeeProfile')->orderBy('name')->get()->map(fn($u) => [
                'id' => $u->id, 'name' => $u->name, 'email' => $u->email,
                'employee_num' => $u->employeeProfile?->employee_num ?? $u->profile?->employee_id,
                'has_salary' => $allSalaries->has($u->id),
                'salary' => $allSalaries->get($u->id)?->base_salary,
                'currency' => $allSalaries->get($u->id)?->currency ?? 'KES',
                'cycle' => $allSalaries->get($u->id)?->payment_cycle ?? 'monthly',
            ]);
            $allSalaries = $allSalaries->values()->map(fn($s) => [
                'user' => $s->user->name, 'salary' => $s->base_salary,
                'currency' => $s->currency, 'cycle' => $s->payment_cycle,
            ]);
        }

        $latestPeriod = PaySlip::max('pay_period');
        $unpaidPeriods = collect();
        if ($isAdmin) {
            $start = now()->subMonths(6)->startOfMonth();
            $end = now()->startOfMonth();
            $period = clone $start;
            while ($period <= $end) {
                $key = $period->format('Y-m');
                $exists = $payslips->first(fn($p) => $p['pay_period'] === $key);
                if (!$exists) {
                    $unpaidPeriods->push(['value' => $key, 'label' => $period->format('F Y')]);
                }
                $period->addMonth();
            }
        }

        return Inertia::render('Payroll/Index', [
            'payslips' => $payslips,
            'salary' => $salary ? ['salary' => $salary->base_salary, 'currency' => $salary->currency, 'cycle' => $salary->payment_cycle] : null,
            'allSalaries' => $allSalaries,
            'employees' => $employees,
            'isAdmin' => $isAdmin,
            'unpaidPeriods' => $unpaidPeriods,
            'latestPeriod' => $latestPeriod?->format('F Y'),
        ]);
    }

    public function show(PaySlip $payslip)
    {
        $user = auth()->user();
        if (!$user->hasRole(['super-admin', 'admin']) && $payslip->user_id !== $user->id) {
            abort(403);
        }
        $payslip->load('user.employeeProfile', 'items');
        $data = [
            'id' => $payslip->id,
            'employee_name' => $payslip->user->name,
            'employee_email' => $payslip->user->email,
            'employee_id' => $payslip->user->employeeProfile?->employee_num ?? '—',
            'period' => $payslip->pay_period->format('F Y'),
            'pay_period' => $payslip->pay_period->format('Y-m-d'),
            'gross' => $payslip->gross_pay,
            'deductions' => $payslip->deductions,
            'net' => $payslip->net_pay,
            'status' => $payslip->status,
            'paid_at' => $payslip->paid_at?->format('d F Y'),
            'items' => $payslip->items->map(fn($i) => [
                'name' => $i->name, 'type' => $i->type, 'amount' => $i->amount,
            ]),
        ];

        return Inertia::render('Payroll/Show', ['payslip' => $data]);
    }

    public function generate(Request $request, PayrollService $payroll)
    {
        $request->validate(['period' => 'required|string|regex:/^\d{4}-\d{2}$/']);
        [$year, $month] = explode('-', $request->period);
        $result = $payroll->generate((int) $year, (int) $month);

        $message = "Generated {$result['generated']} payslip(s) for {$result['period']}.";
        if ($result['generated'] > 0) {
            $published = $payroll->publish((int) $year, (int) $month);
            $message .= " Published {$published}.";
        }

        return redirect()->back()->with('success', $message);
    }

    public function markAsPaid(PaySlip $payslip)
    {
        $payslip->update(['status' => 'paid', 'paid_at' => now()]);
        return redirect()->back()->with('success', 'Payslip marked as paid.');
    }

    public function storeSalary(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'base_salary' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'payment_cycle' => 'required|in:monthly,bi-weekly,weekly',
        ]);

        SalaryStructure::updateOrCreate(
            ['user_id' => $validated['user_id']],
            ['base_salary' => $validated['base_salary'], 'currency' => $validated['currency'], 'payment_cycle' => $validated['payment_cycle']],
        );

        return redirect()->back()->with('success', 'Salary structure saved.');
    }
}
