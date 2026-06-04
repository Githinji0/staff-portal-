<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Announcement;
use App\Models\LeaveRequest;
use App\Models\CourseEnrollment;
use App\Models\Okr;
use App\Models\KpiEntry;
use App\Models\Kpi;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $announcements = Announcement::where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        })->whereNotNull('published_at')->latest('published_at')->take(2)->get()->map(function ($a) {
            return ['id' => $a->id, 'title' => $a->title, 'type' => $a->type, 'priority' => $a->priority, 'published_at' => $a->published_at?->diffForHumans(), 'is_pinned' => $a->is_pinned];
        });

        $pendingLeaves = LeaveRequest::where('user_id', $user->id)->where('status', 'pending')->count();
        $approvedLeaves = LeaveRequest::where('user_id', $user->id)->where('status', 'approved')->count();
        $activeOkrs = Okr::where('user_id', $user->id)->where('status', 'active')->get();
        $courses = CourseEnrollment::where('user_id', $user->id)->with('course')->get()->map(function ($e) {
            return ['id' => $e->id, 'title' => $e->course->title, 'progress' => $e->progress, 'status' => $e->status];
        });

        $tasks = Task::with('assignee')
            ->where('assignee_id', $user->id)
            ->where('status', '!=', 'completed')
            ->latest()
            ->take(8)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id, 'title' => $t->title, 'priority' => $t->priority,
                'status' => $t->status, 'due_date' => $t->due_date?->format('Y-m-d'),
            ]);

        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $plannedTasks = Task::where('assignee_id', $user->id)
            ->whereNotNull('planned_date')
            ->where('planned_date', '>=', $weekStart)
            ->where('planned_date', '<=', $weekEnd)
            ->orderBy('planned_date')
            ->orderBy('planned_start')
            ->get()
            ->map(fn($t) => [
                'id' => $t->id, 'title' => $t->title, 'priority' => $t->priority,
                'status' => $t->status,
                'planned_date' => $t->planned_date?->format('Y-m-d'),
                'planned_start' => $t->planned_start ? date('H:i', strtotime($t->planned_start)) : null,
                'planned_end' => $t->planned_end ? date('H:i', strtotime($t->planned_end)) : null,
            ]);

        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $weekStart->copy()->addDays($i);
            $weekDays[] = [
                'label' => $day->format('D'),
                'date' => $day->format('Y-m-d'),
                'is_today' => $day->isToday(),
            ];
        }

        return Inertia::render('Dashboard', [
            'announcements' => $announcements,
            'stats' => ['pendingLeaves' => $pendingLeaves, 'approvedLeaves' => $approvedLeaves, 'activeOkrs' => $activeOkrs->count(), 'courses' => $courses->count()],
            'activeOkrs' => $activeOkrs,
            'courseEnrollments' => $courses,
            'kpiTrends' => $this->getKpiTrends($user->id),
            'tasks' => $tasks,
            'plannedTasks' => $plannedTasks,
            'weekDays' => $weekDays,
        ]);
    }

    private function getKpiTrends(int $userId): array
    {
        $trendStart = now()->subMonths(11)->startOfMonth();
        $entries = KpiEntry::with('kpi')
            ->where('user_id', $userId)
            ->where('period', '>=', $trendStart->format('Y-m'))
            ->where('period', '<=', now()->format('Y-m'))
            ->get();

        $trends = [];
        foreach ($entries->groupBy('kpi_id') as $kpiId => $group) {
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

        return $trends;
    }
}
