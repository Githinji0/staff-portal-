<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $leaveRequests = LeaveRequest::with('user.profile.department')
            ->when(!$user->hasRole(['super-admin', 'admin', 'manager']), fn($q) => $q->where('user_id', $user->id))
            ->latest()->get()->map(fn($l) => [
                'id' => $l->id, 'user' => $l->user->name, 'type' => $l->type, 'start_date' => $l->start_date->format('Y-m-d'),
                'end_date' => $l->end_date->format('Y-m-d'), 'status' => $l->status, 'reason' => $l->reason,
                'notes' => $l->notes, 'created_at' => $l->created_at->diffForHumans(),
            ]);

        return Inertia::render('HrServices/LeaveRequests', ['leaveRequests' => $leaveRequests]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:annual,sick,personal,maternity,paternity,other',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:500',
        ]);

        LeaveRequest::create(array_merge($validated, ['user_id' => auth()->id()]));

        return redirect()->back()->with('success', 'Leave request submitted.');
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        if ($request->has('status') && in_array($request->status, ['approved', 'rejected'])) {
            $leaveRequest->update([
                'status' => $request->status,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'notes' => $request->notes,
            ]);
            return redirect()->back()->with('success', 'Leave request ' . $request->status . '.');
        }
        return redirect()->back()->with('error', 'Invalid action.');
    }
}
