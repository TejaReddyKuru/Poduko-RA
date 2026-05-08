<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SleepLogController extends Controller
{
    public function index()
    {
        $sleepLogs = auth()->user()->sleepLogs()->latest('sleep_date')->paginate(10);
        return view('sleep-logs.index', compact('sleepLogs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sleep_date' => 'required|date|unique:sleep_logs,sleep_date,NULL,id,user_id,' . auth()->id(),
            'duration' => 'required|numeric|min:0|max:24',
            'quality' => 'required|integer|min:1|max:5',
            'screen_time' => 'nullable|numeric|min:0|max:24',
        ]);

        auth()->user()->sleepLogs()->create($validated);

        return redirect()->back()->with('success', 'Sleep log added successfully!');
    }
}
