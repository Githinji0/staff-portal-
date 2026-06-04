<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\User;
use App\Models\Profile;
use App\Models\Department;
use App\Models\ActivityLog;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $authUser = auth()->user();
        $isHod = $authUser->hasRole('hod');
        $isHr = $authUser->hasRole('hr');
        $canAdd = $authUser->hasRole(['super-admin', 'admin', 'hr']);

        $hodDeptIds = $isHod ? $authUser->departmentHeads()->pluck('department_id') : collect();

        $usersQuery = User::with('profile.department');
        if ($isHod && $hodDeptIds->isNotEmpty()) {
            $usersQuery->whereHas('profile', fn($q) => $q->whereIn('department_id', $hodDeptIds));
        }

        $stats = [
            'totalUsers' => (clone $usersQuery)->count(),
            'totalRoles' => Role::count(),
            'recentLogs' => ActivityLog::count(),
        ];

        $users = $usersQuery->get()->map(function ($u) {
            return [
                'id' => $u->id, 'name' => $u->name, 'email' => $u->email,
                'roles' => $u->getRoleNames(),
                'department' => $u->profile?->department?->name,
                'department_id' => $u->profile?->department_id,
                'position' => $u->profile?->position,
                'employee_id' => $u->profile?->employee_id,
                'phone' => $u->profile?->phone,
                'hire_date' => $u->profile?->hire_date?->format('Y-m-d'),
                'created_at' => $u->created_at->format('Y-m-d'),
            ];
        });

        $logs = ActivityLog::with('user')->latest()->take(50)->get()->map(function ($l) {
            return ['id' => $l->id, 'user' => $l->user?->name, 'action' => $l->action, 'subject_type' => class_basename($l->subject_type ?? ''), 'created_at' => $l->created_at->diffForHumans()];
        });

        $departments = Department::with('profiles.user')->get()->map(function ($d) use ($authUser) {
            $hod = $d->profiles->first(fn($p) => $p->user->hasRole('hod'));
            return [
                'id' => $d->id,
                'name' => $d->name,
                'code' => $d->code,
                'employee_count' => $d->profiles->count(),
                'head_id' => $hod?->user_id,
                'head' => $hod?->user->name,
                'employees' => $d->profiles->sortBy('user.name')->values()->map(fn($p) => [
                    'id' => $p->user_id,
                    'name' => $p->user->name,
                    'position' => $p->position,
                    'employee_id' => $p->employee_id,
                ]),
            ];
        });
        $roles = Role::select('id', 'name')->get();
        $allUsers = User::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Admin/Index', [
            'stats' => $stats, 'users' => $users, 'logs' => $logs,
            'departments' => $departments, 'availableRoles' => $roles,
            'allUsers' => $allUsers, 'canAdd' => $canAdd,
        ]);
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();
        if (!$authUser->hasRole(['super-admin', 'admin', 'hr'])) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|string|exists:roles,name',
            'employee_id' => 'required|string|unique:profiles,employee_id',
            'position' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:20',
            'hire_date' => 'nullable|date',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        Profile::create([
            'user_id' => $user->id,
            'employee_id' => $validated['employee_id'],
            'position' => $validated['position'],
            'department_id' => $validated['department_id'],
            'phone' => $validated['phone'],
            'hire_date' => $validated['hire_date'],
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_EMPLOYEE',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => ['employee_id' => $validated['employee_id'], 'email' => $validated['email']],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Employee created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $authUser = auth()->user();
        if (!$authUser->hasRole(['super-admin', 'admin', 'hr', 'hod'])) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => 'required|string|exists:roles,name',
            'employee_id' => ['required', 'string', Rule::unique('profiles', 'employee_id')->ignore($user->id, 'user_id')],
            'position' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:20',
            'hire_date' => 'nullable|date',
        ]);

        $user->update(['name' => $validated['name'], 'email' => $validated['email']]);
        $user->syncRoles([$validated['role']]);

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'employee_id' => $validated['employee_id'],
                'position' => $validated['position'],
                'department_id' => $validated['department_id'],
                'phone' => $validated['phone'],
                'hire_date' => $validated['hire_date'],
            ]
        );

        ActivityLog::create([
            'user_id' => $authUser->id,
            'action' => 'UPDATE_EMPLOYEE',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => ['employee_id' => $validated['employee_id'], 'email' => $validated['email']],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Employee updated successfully.');
    }

    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'user_id' => 'required|exists:users,id',
        ]);

        $department = Department::create([
            'name' => $validated['name'],
            'code' => strtoupper(substr($validated['name'], 0, 3)),
        ]);

        $hod = User::find($validated['user_id']);
        $hod->assignRole('hod');
        Profile::updateOrCreate(
            ['user_id' => $hod->id],
            ['department_id' => $department->id]
        );

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_DEPARTMENT',
            'subject_type' => Department::class,
            'subject_id' => $department->id,
            'properties' => ['name' => $validated['name'], 'hod' => $hod->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Department created with HOD.');
    }

    public function updateDepartmentHead(Request $request, Department $department)
    {
        $validated = $request->validate(['user_id' => 'required|exists:users,id']);

        $previousHod = User::role('hod')->whereHas('profile', fn($q) => $q->where('department_id', $department->id))->first();
        if ($previousHod && $previousHod->id !== (int) $validated['user_id']) {
            $previousHod->removeRole('hod');
        }

        $newHod = User::find($validated['user_id']);
        $newHod->assignRole('hod');
        Profile::updateOrCreate(
            ['user_id' => $newHod->id],
            ['department_id' => $department->id]
        );

        return redirect()->back()->with('success', 'Department HOD updated.');
    }

    public function destroyDepartment(Department $department)
    {
        if ($department->profiles()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete department with assigned employees.');
        }
        $department->delete();
        return redirect()->back()->with('success', 'Department deleted.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $authUser = auth()->user();
        if (!$authUser->hasRole(['super-admin', 'admin'])) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => $validated['password']]);

        ActivityLog::create([
            'user_id' => $authUser->id,
            'action' => 'RESET_PASSWORD',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => ['email' => $user->email],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Password for ' . $user->name . ' has been reset.');
    }
}
