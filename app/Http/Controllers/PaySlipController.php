<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\PaySlip;

class PaySlipController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $paySlips = PaySlip::with('user.profile')
            ->when(!$user->hasRole(['super-admin', 'admin']), fn($q) => $q->where('user_id', $user->id))
            ->latest()->get()->map(fn($p) => [
                'id' => $p->id, 'period' => $p->period_start->format('M Y'), 'gross' => $p->gross_amount,
                'deductions' => $p->deductions, 'net' => $p->net_amount, 'currency' => $p->currency,
                'status' => $p->status,
            ]);

        return Inertia::render('HrServices/PaySlips', ['paySlips' => $paySlips]);
    }
}
