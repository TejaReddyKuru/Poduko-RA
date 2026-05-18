<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('feedback.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('feedback.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Unit V: Form Validation
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'rating' => 'required|integer|between:1,5',
        ], [
            // Custom Error Messages
            'message.min' => 'Please provide a more detailed message (at least 10 characters).',
        ]);

        // Unit IV: Request Data Retrieval
        $subject = $request->input('subject');
        
        // Simulating logic
        Log::info('Feedback received', $validated);

        // Unit IV: Sending Emails (Simulated via log)
        // Mail::raw("New feedback: " . $request->message, function($msg) use ($subject) {
        //     $msg->to('admin@podukora.com')->subject($subject);
        // });

        // Unit II: Redirection with Data
        return redirect()->route('feedback.create')
            ->with('status', 'Feedback submitted successfully!')
            ->withCookie(cookie('last_feedback_subject', $subject, 60)); // Unit II: Attaching Cookies
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Unit II: JSON Response
        return response()->json([
            'id' => $id,
            'message' => 'Feedback details fetched'
        ]);
    }
}
