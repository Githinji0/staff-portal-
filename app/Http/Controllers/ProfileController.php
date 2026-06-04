<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load(['profile.department', 'profile.manager.profile']);
        return Inertia::render('Profile/Index', ['profileUser' => $this->mapUser($user)]);
    }

    public function show(User $user)
    {
        $user->load(['profile.department', 'profile.manager.profile']);
        return Inertia::render('Profile/Index', ['profileUser' => $this->mapUser($user)]);
    }

    private function mapUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->created_at?->format('Y-m-d'),
            'roles' => $user->getRoleNames(),
            'profile' => $user->profile ? [
                'employee_id' => $user->profile->employee_id,
                'phone' => $user->profile->phone,
                'position' => $user->profile->position,
                'hire_date' => $user->profile->hire_date,
                'department' => $user->profile->department ? ['name' => $user->profile->department->name] : null,
                'manager' => $user->profile->manager ? ['name' => $user->profile->manager->name] : null,
            ] : null,
        ];
    }
}
