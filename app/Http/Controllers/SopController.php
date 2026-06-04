<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Sop;
use App\Models\Department;

class SopController extends Controller
{
    public function index()
    {
        $sops = Sop::with('user', 'department')->latest()->get()->map(fn($s) => [
            'id' => $s->id, 'title' => $s->title, 'department' => $s->department?->name, 'status' => $s->status,
            'version' => $s->version, 'author' => $s->user->name, 'effective_date' => $s->effective_date?->format('Y-m-d'),
            'review_date' => $s->review_date?->format('Y-m-d'),
        ]);
        $departments = Department::select('id', 'name')->get();

        return Inertia::render('Knowledge/Sops', ['sops' => $sops, 'departments' => $departments]);
    }
}
