<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Task;
use App\Models\User;
use App\Models\Department;
use App\Models\DepartmentHead;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isHod = DepartmentHead::where('user_id', $user->id)->exists();

        $tasks = Task::with(['creator', 'assignee', 'company'])
            ->when(!$isHod && !$user->hasRole(['super-admin', 'admin']), fn($q) => $q->where('assignee_id', $user->id))
            ->latest()
            ->take(100)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id, 'title' => $t->title, 'description' => $t->description,
                'priority' => $t->priority, 'status' => $t->status,
                'creator' => $t->creator->name, 'assignee' => $t->assignee?->name,
                'company' => $t->company?->name, 'due_date' => $t->due_date?->format('Y-m-d'),
                'completed_at' => $t->completed_at?->format('Y-m-d'), 'created_at' => $t->created_at->diffForHumans(),
                'planned_date' => $t->planned_date?->format('Y-m-d'),
                'planned_start' => $t->planned_start ? date('H:i', strtotime($t->planned_start)) : null,
                'planned_end' => $t->planned_end ? date('H:i', strtotime($t->planned_end)) : null,
            ]);

        $hodDepartments = DepartmentHead::where('user_id', $user->id)->with('department')->get()->pluck('department');

        $assignableUsers = collect();
        if ($user->hasRole(['super-admin', 'admin'])) {
            $assignableUsers = User::orderBy('name')->get()->map(fn($u) => ['id' => $u->id, 'name' => $u->name]);
        } elseif ($isHod) {
            $departmentIds = $hodDepartments->pluck('id');
            $assignableUsers = User::whereHas('employeeProfile', fn($q) => $q->whereIn('department_id', $departmentIds))
                ->orWhereHas('profile', fn($q) => $q->whereIn('department_id', $departmentIds))
                ->orderBy('name')->get()->map(fn($u) => ['id' => $u->id, 'name' => $u->name]);
        }

        $departments = Department::select('id', 'name')->get();

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'assignableUsers' => $assignableUsers,
            'departments' => $departments,
            'isHod' => $isHod,
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $isHod = DepartmentHead::where('user_id', $user->id)->exists();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,critical',
            'assignee_id' => 'nullable|exists:users,id',
            'company_id' => 'nullable|exists:departments,id',
            'due_date' => 'nullable|date',
            'planned_date' => 'nullable|date',
            'planned_start' => 'nullable|date_format:H:i',
            'planned_end' => 'nullable|date_format:H:i|after:planned_start',
        ]);

        if (!$user->hasRole(['super-admin', 'admin', 'manager']) && !$isHod) {
            $validated['assignee_id'] = null;
        }

        $task = Task::create(array_merge($validated, ['creator_id' => auth()->id()]));

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_TASK',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'properties' => ['title' => $task->title, 'assignee_id' => $task->assignee_id],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Task created.');
    }

    public function update(Request $request, Task $task)
    {
        $user = auth()->user();
        $isHod = DepartmentHead::where('user_id', $user->id)->exists();

        $validated = $request->validate([
            'status' => 'sometimes|in:backlog,todo,in_progress,review,completed',
            'priority' => 'sometimes|in:low,medium,high,critical',
            'assignee_id' => 'nullable|exists:users,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'planned_date' => 'nullable|date',
            'planned_start' => 'nullable|date_format:H:i',
            'planned_end' => 'nullable|date_format:H:i|after:planned_start',
        ]);

        if (!$user->hasRole(['super-admin', 'admin', 'manager']) && !$isHod) {
            unset($validated['assignee_id']);
        }

        if (isset($validated['status']) && $validated['status'] === 'completed') {
            $validated['completed_at'] = now();
        }

        $task->update($validated);

        return redirect()->back()->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE_TASK',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'properties' => ['title' => $task->title],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->back()->with('success', 'Task deleted.');
    }
}
