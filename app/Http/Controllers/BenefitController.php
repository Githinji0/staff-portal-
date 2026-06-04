<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Benefit;
use App\Models\BenefitAssignment;

class BenefitController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $benefits = Benefit::where('is_active', true)->get()->map(fn($b) => [
            'id' => $b->id, 'name' => $b->name, 'type' => $b->type, 'provider' => $b->provider,
            'coverage' => $b->coverage_amount,
        ]);

        $myBenefits = BenefitAssignment::with('benefit')->where('user_id', $user->id)->get()->map(fn($a) => [
            'id' => $a->id, 'name' => $a->benefit->name, 'type' => $a->benefit->type,
            'enrolled_at' => $a->enrolled_at?->format('Y-m-d'), 'status' => $a->status,
        ]);

        return Inertia::render('HrServices/Benefits', ['benefits' => $benefits, 'myBenefits' => $myBenefits]);
    }
}
