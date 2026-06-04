<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('user')
            ->where(function ($q) { $q->whereNull('expires_at')->orWhere('expires_at', '>', now()); })
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->get()->map(fn($a) => [
                'id' => $a->id, 'title' => $a->title, 'content' => $a->content, 'type' => $a->type,
                'priority' => $a->priority, 'author' => $a->user->name, 'published_at' => $a->published_at?->diffForHumans(),
                'is_pinned' => $a->is_pinned,
            ]);

        return Inertia::render('Comms/Announcements', ['announcements' => $announcements]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:news,announcement,alert',
            'priority' => 'required|in:low,normal,high,urgent',
        ]);

        Announcement::create(array_merge($validated, ['user_id' => auth()->id(), 'published_at' => now()]));

        return redirect()->back()->with('success', 'Announcement created.');
    }
}
