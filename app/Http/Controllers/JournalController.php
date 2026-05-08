<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        $entries = auth()->user()->journalEntries()->latest('entry_date')->paginate(10);
        return view('journal.index', compact('entries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'mood' => 'required|string|max:50',
            'content' => 'required|string',
        ]);

        auth()->user()->journalEntries()->create($validated);

        return redirect()->back()->with('success', 'Journal entry saved!');
    }
}
