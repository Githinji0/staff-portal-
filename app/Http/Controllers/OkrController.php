<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Okr;
use Illuminate\Http\Request;

class OkrController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $okrs = Okr::with('user')
            ->when(!$user->hasRole(['super-admin', 'admin', 'manager']), fn($q) => $q->where('user_id', $user->id))
            ->latest()->get()->map(fn($o) => [
                'id' => $o->id, 'title' => $o->title, 'user' => $o->user->name, 'type' => $o->type,
                'quarter' => 'Q' . $o->quarter . ' ' . $o->year, 'progress' => $o->progress,
                'status' => $o->status, 'key_results' => $o->key_results,
            ]);

        return Inertia::render('Lnd/Okrs', ['okrs' => $okrs]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'key_results' => 'nullable|array',
            'quarter' => 'required|integer|between:1,4',
            'year' => 'required|integer|min:2024',
            'type' => 'required|in:personal,team,company',
        ]);

        Okr::create(array_merge($validated, ['user_id' => auth()->id()]));

        return redirect()->back()->with('success', 'OKR created.');
    }

    public function update(Request $request, Okr $okr)
    {
        $data = array_filter($request->only('progress', 'status'), fn($v) => !is_null($v));
        $okr->update($data);
        return redirect()->back()->with('success', 'OKR updated.');
    }
}
