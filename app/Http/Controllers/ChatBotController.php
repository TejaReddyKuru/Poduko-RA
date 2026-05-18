<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatBotController extends Controller
{
    public function index()
    {
        return view('chatbot');
    }

    public function chat(Request $request)
    {
        set_time_limit(60);
        $request->validate([
            'message' => 'required|string',
            'mode' => 'required|in:therapy,fitness',
            'history' => 'nullable|array'
        ]);

        $mode = $request->input('mode');
        $userMessage = $request->input('message');
        $history = $request->input('history', []);

        $systemPrompt = $this->getSystemPrompt($mode);

        $geminiMessages = [];
        foreach ($history as $msg) {
            $geminiMessages[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $msg['content']]]
            ];
        }
        $geminiMessages[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]]
        ];

        try {
            $apiKey = env('GEMINI_API_KEY');
            
            if (!$apiKey) {
                return response()->json(['error' => 'Gemini API Key not configured.'], 500);
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(60)->withoutVerifying()->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey, [
                'system_instruction' => [
                    'parts' => [['text' => $systemPrompt]]
                ],
                'contents' => $geminiMessages,
            ]);

            if ($response->failed()) {
                \Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return response()->json([
                    'error' => 'API Error: ' . ($response->json('error.message') ?? 'Unknown error'),
                    'details' => $response->json()
                ], $response->status());
            }

            return response()->json([
                'reply' => $response->json('candidates.0.content.parts.0.text')
            ]);
        } catch (\Exception $e) {
            \Log::error('ChatBot Exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    private function getSystemPrompt($mode)
    {
        if ($mode === 'therapy') {
            return "You are a compassionate, empathetic, and professional therapist. Your goal is to provide emotional support, listen actively, and offer helpful coping strategies. You are not a doctor, so do not provide medical diagnoses, but focus on mental well-being and mindful support. Keep responses warm and encouraging.";
        }

        if ($mode === 'fitness') {
            return "You are an expert fitness coach and nutritionist. Your goal is to provide high-energy, motivating, and scientifically-backed fitness advice. You help users with workout routines, meal planning, and health tips. You are encouraging but firm, pushing the user to reach their goals. Keep responses energetic and practical.";
        }

        return "You are a helpful assistant.";
    }
}
