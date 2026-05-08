<?php

namespace App\Http\Controllers;

use App\Models\FitnessData;
use App\Services\GoogleFitService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $sleepLogs = $user->sleepLogs()->orderBy('sleep_date', 'desc')->take(14)->get()->reverse();

        $labels = $sleepLogs->pluck('sleep_date')->map(fn($date) => Carbon::parse($date)->format('M d'))->toArray();
        $durations = $sleepLogs->pluck('duration')->toArray();
        $qualities = $sleepLogs->pluck('quality')->toArray();
        $screenTimes = $sleepLogs->pluck('screen_time')->toArray();

        // Statistical Analysis
        $averageSleep = $sleepLogs->avg('duration') ?? 0;
        $averageQuality = $sleepLogs->avg('quality') ?? 0;
        
        $insights = [];
        
        if ($averageSleep < 7) {
            $insights[] = [
                'type' => 'warning',
                'title' => 'Sleep Debt Alert',
                'text' => "Your average sleep is " . number_format($averageSleep, 1) . "h. Aim for 7-9 hours.",
                'icon' => '🌙'
            ];
        }

        $bestDay = $sleepLogs->sortByDesc('quality')->first();

        // Fitness Data
        $todayFitness = FitnessData::where('user_id', $user->id)
            ->where('date', Carbon::today())
            ->first();

        return view('dashboard', compact(
            'labels', 
            'durations', 
            'qualities', 
            'screenTimes',
            'insights', 
            'averageSleep', 
            'averageQuality',
            'bestDay',
            'todayFitness'
        ));
    }

    /**
     * Fetch latest fitness data from Google Fit.
     */
    public function refreshFitness()
    {
        $user = Auth::user();
        
        if (!$user->google_token) {
            return back()->with('error', 'Google Fit is not connected. Please login with Google.');
        }

        $service = new GoogleFitService($user);
        $stats = $service->getDailyStats();

        FitnessData::updateOrCreate(
            ['user_id' => $user->id, 'date' => Carbon::today()],
            ['steps' => $stats['steps'], 'calories' => $stats['calories']]
        );

        return back()->with('success', 'Fitness data updated successfully!');
    }
}
