<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeaveRequest;
use App\Models\PaySlip;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ExternalSyncController extends Controller
{
    public function hrisSync(Request $request)
    {
        $request->validate(['action' => 'required|in:employees,departments,leave']);
        $user = auth()->user();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'HRIS_SYNC_' . strtoupper($request->action),
            'subject_type' => 'ExternalSync',
            'properties' => ['action' => $request->action, 'timestamp' => now()],
            'ip_address' => $request->ip(),
        ]);

        return match ($request->action) {
            'employees' => response()->json(['data' => User::with('profile.department')->get()]),
            'departments' => response()->json(['data' => \App\Models\Department::all()]),
            'leave' => response()->json(['data' => LeaveRequest::with('user.profile')->where('status', 'pending')->get()]),
        };
    }

    public function commsSync(Request $request)
    {
        $announcements = \App\Models\Announcement::whereNotNull('published_at')->latest()->take(10)->get();
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'COMMS_SYNC',
            'subject_type' => 'ExternalSync',
            'properties' => ['count' => $announcements->count(), 'timestamp' => now()],
            'ip_address' => $request->ip(),
        ]);
        return response()->json(['data' => $announcements]);
    }

    public function itsmSync(Request $request)
    {
        $courses = Course::where('status', 'published')->get();
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'ITSM_SYNC',
            'subject_type' => 'ExternalSync',
            'properties' => ['count' => $courses->count(), 'timestamp' => now()],
            'ip_address' => $request->ip(),
        ]);
        return response()->json(['data' => $courses]);
    }
}
