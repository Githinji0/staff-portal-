<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Course;
use App\Models\CourseEnrollment;

class CourseController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $courses = Course::where('status', 'published')->get()->map(fn($c) => [
            'id' => $c->id, 'title' => $c->title, 'category' => $c->category, 'level' => $c->level,
            'duration' => $c->duration_minutes, 'provider' => $c->provider, 'is_mandatory' => $c->is_mandatory,
        ]);

        $myEnrollments = CourseEnrollment::with('course')->where('user_id', $user->id)->get()->map(fn($e) => [
            'id' => $e->id, 'course_id' => $e->course_id, 'title' => $e->course->title, 'progress' => $e->progress,
            'status' => $e->status, 'score' => $e->score, 'completed_at' => $e->completed_at?->format('Y-m-d'),
        ]);

        return Inertia::render('Lnd/Courses', ['courses' => $courses, 'myEnrollments' => $myEnrollments]);
    }

    public function enroll(Course $course)
    {
        $user = auth()->user();
        if (!CourseEnrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
            CourseEnrollment::create(['user_id' => $user->id, 'course_id' => $course->id]);
        }
        return redirect()->back()->with('success', 'Enrolled in course.');
    }
}
