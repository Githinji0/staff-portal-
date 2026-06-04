<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Kpi;
use App\Models\KpiEntry;
use App\Models\User;
use Illuminate\Http\Request;

class KpiController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole(['super-admin', 'admin']);
        $period = $request->period ?? now()->format('Y-m');

        $kpis = Kpi::where('is_active', true)->orderBy('name')->get();

        $entries = KpiEntry::with(['kpi', 'user', 'assignedBy'])
            ->where('period', $period)
            ->when(!$isAdmin, fn($q) => $q->where('user_id', $user->id))
            ->get()
            ->map(fn($e) => [
                'id' => $e->id,
                'kpi_id' => $e->kpi_id,
                'kpi_name' => $e->kpi->name,
                'kpi_unit' => $e->kpi->unit,
                'user_id' => $e->user_id,
                'user_name' => $e->user->name,
                'assigned_by' => $e->assignedBy?->name,
                'target' => (float) $e->target_value,
                'actual' => (float) $e->actual_value,
                'weight' => (float) $e->weight,
                'rating' => $e->rating,
                'score' => (float) $e->score_percentage,
                'notes' => $e->notes,
            ]);

        $employees = $isAdmin ? User::orderBy('name')->get()->map(fn($u) => ['id' => $u->id, 'name' => $u->name]) : [];

        $periods = collect();
        $start = now()->subMonths(11)->startOfMonth();
        $end = now()->addMonth()->startOfMonth();
        while ($start <= $end) {
            $key = $start->format('Y-m');
            $periods->push(['value' => $key, 'label' => $start->format('M Y')]);
            $start->addMonth();
        }

        $targetUserId = $isAdmin && $request->user ? (int) $request->user : $user->id;

        $trendStart = now()->subMonths(11)->startOfMonth();
        $trendEntries = KpiEntry::with('kpi')
            ->where('user_id', $targetUserId)
            ->where('period', '>=', $trendStart->format('Y-m'))
            ->where('period', '<=', now()->format('Y-m'))
            ->get();

        $trends = [];
        foreach ($trendEntries->groupBy('kpi_id') as $kpiId => $group) {
            $first = $group->first();
            $data = $group->sortBy('period')->values()->map(fn($e) => [
                'period' => $e->period,
                'label' => \Carbon\Carbon::parse($e->period . '-01')->format('M y'),
                'score' => (float) $e->score_percentage,
                'target' => (float) $e->target_value,
                'actual' => (float) $e->actual_value,
            ]);
            $trends[] = [
                'kpi_id' => $kpiId,
                'kpi_name' => $first->kpi->name,
                'unit' => $first->kpi->unit,
                'data' => $data,
            ];
        }

        return Inertia::render('Kpis/Index', [
            'kpis' => $kpis,
            'entries' => $entries,
            'trends' => $trends,
            'employees' => $employees,
            'isAdmin' => $isAdmin,
            'periods' => $periods,
            'currentPeriod' => $period,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kpi_id' => 'required|exists:kpis,id',
            'user_id' => 'required|exists:users,id',
            'target_value' => 'required|numeric|min:0',
            'weight' => 'required|numeric|min:0|max:100',
            'period' => 'required|string|size:7',
        ]);

        $validated['assigned_by'] = auth()->id();

        KpiEntry::updateOrCreate(
            ['kpi_id' => $validated['kpi_id'], 'user_id' => $validated['user_id'], 'period' => $validated['period']],
            $validated
        );

        return redirect()->back()->with('success', 'KPI entry saved.');
    }

    public function updateResult(Request $request, KpiEntry $kpiEntry)
    {
        $validated = $request->validate([
            'actual_value' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $target = (float) $kpiEntry->target_value;
        $actual = (float) $validated['actual_value'];
        $score = $target > 0 ? round(($actual / $target) * 100, 2) : 0;

        $rating = match (true) {
            $score >= 120 => 'far_exceeds',
            $score >= 100 => 'exceeds',
            $score >= 80  => 'meets',
            $score >= 60  => 'below',
            default       => 'far_below',
        };

        $kpiEntry->update([
            'actual_value' => $actual,
            'score_percentage' => $score,
            'rating' => $rating,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->back()->with('success', 'KPI result recorded.');
    }

    public function destroy(KpiEntry $kpiEntry)
    {
        $kpiEntry->delete();
        return redirect()->back()->with('success', 'KPI entry removed.');
    }
}
